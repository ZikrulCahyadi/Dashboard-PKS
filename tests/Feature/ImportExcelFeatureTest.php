<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\KpiPeriode;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ImportExcelFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createExcelFile(array $data, string $filename = 'test.xlsx')
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template');
        
        $sheet->setCellValue('C2', $data['tahun'] ?? 2026);
        $sheet->setCellValue('C3', $data['bulan'] ?? 8);
        $sheet->setCellValue('C4', 'Test Import');
        
        $sheet->setCellValue('A6', 'Kode');
        $sheet->setCellValue('B6', 'Indikator');
        $sheet->setCellValue('C6', 'Realisasi');
        $sheet->setCellValue('D6', 'Anggaran');
        
        $row = 7;
        foreach ($data['rows'] as $item) {
            $sheet->setCellValue('A'.$row, $item['kode']);
            $sheet->setCellValue('B'.$row, 'Label');
            $sheet->setCellValue('C'.$row, $item['realisasi'] ?? null);
            $sheet->setCellValue('D'.$row, $item['anggaran'] ?? null);
            $row++;
        }
        
        $path = storage_path('framework/testing/' . $filename);
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0777, true);
        }
        $writer = new Xlsx($spreadsheet);
        $writer->save($path);
        
        return new UploadedFile($path, $filename, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
    }

    private function getValidRows()
    {
        return [
            ['kode' => 'tbs_proses', 'realisasi' => 293245000, 'anggaran' => 295242000],
            ['kode' => 'kapasitas', 'realisasi' => 87.56, 'anggaran' => 90],
            ['kode' => 'biaya', 'realisasi' => 66.71, 'anggaran' => 74.22],
            ['kode' => 'uf_commercial', 'realisasi' => 81.5, 'anggaran' => 82.22],
            ['kode' => 'oer', 'realisasi' => 20.37, 'anggaran' => 20.89],
            ['kode' => 'ker', 'realisasi' => 4.79, 'anggaran' => 4.85],
            ['kode' => 'alb', 'realisasi' => 3.41, 'anggaran' => 3.50],
            ['kode' => 'oil_losses', 'realisasi' => 1.277, 'anggaran' => 1.278],
            ['kode' => 'kernel_losses', 'realisasi' => 0.131, 'anggaran' => 0.132],
        ];
    }

    public function test_viewer_ditolak()
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        
        $response = $this->actingAs($viewer)->get(route('input.template'));
        $response->assertStatus(403);
        
        $response = $this->actingAs($viewer)->post(route('input.preview'));
        $response->assertStatus(403);
    }

    public function test_unduh_template_sukses()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->get(route('input.template'));
        $response->assertStatus(200);
        $this->assertStringContainsString('Template_Import_Mill_Performance.xlsx', $response->headers->get('Content-Disposition'));
    }

    public function test_preview_import_berhasil_dan_hitung_achievement()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $file = $this->createExcelFile(['tahun' => 2026, 'bulan' => 8, 'rows' => $this->getValidRows()]);
        
        $response = $this->actingAs($admin)->post(route('input.preview'), [
            'excel_file' => $file
        ]);
        
        $response->assertStatus(200);
        $response->assertViewHas('isExists', false);
        $response->assertViewHas('errors', []);
        
        $previewData = $response->viewData('previewData');
        
        // Cek beberapa nilai achievement
        $achievementTbs = collect($previewData)->firstWhere('kode', 'tbs_proses')['achievement'];
        $this->assertEquals(99.32, round($achievementTbs, 2));

        $achievementBiaya = collect($previewData)->firstWhere('kode', 'biaya')['achievement'];
        $this->assertEquals(111.26, round($achievementBiaya, 2));
    }

    public function test_preview_kode_tak_dikenal_ditolak()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $rows = $this->getValidRows();
        $rows[] = ['kode' => 'kode_palsu', 'realisasi' => 10, 'anggaran' => 10]; // Invalid code

        $file = $this->createExcelFile(['rows' => $rows]);
        
        $response = $this->actingAs($admin)->post(route('input.preview'), [
            'excel_file' => $file
        ]);
        
        $response->assertStatus(200);
        $errors = $response->viewData('errors');
        
        $this->assertTrue(collect($errors)->contains(function ($val) {
            return str_contains($val, 'tidak dikenali');
        }));
    }

    public function test_preview_nilai_negatif_ditolak()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $rows = $this->getValidRows();
        $rows[0]['realisasi'] = -100; // tbs_proses negatif

        $file = $this->createExcelFile(['rows' => $rows]);
        
        $response = $this->actingAs($admin)->post(route('input.preview'), [
            'excel_file' => $file
        ]);
        
        $response->assertStatus(200);
        $errors = $response->viewData('errors');
        
        $this->assertTrue(collect($errors)->contains(function ($val) {
            return str_contains($val, 'tidak boleh negatif');
        }));
    }

    public function test_konfirmasi_periode_sudah_ada()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Insert existing period
        KpiPeriode::create(['tipe' => 'realisasi', 'tahun' => 2026, 'bulan' => 8, 'tbs_kg' => 1]);

        $file = $this->createExcelFile(['tahun' => 2026, 'bulan' => 8, 'rows' => $this->getValidRows()]);
        
        $response = $this->actingAs($admin)->post(route('input.preview'), [
            'excel_file' => $file
        ]);
        
        $response->assertStatus(200);
        $this->assertTrue($response->viewData('isExists'));
    }
}
