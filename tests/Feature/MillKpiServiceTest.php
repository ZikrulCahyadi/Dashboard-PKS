<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\DataBulanan;

class MillKpiServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_achievement_calculations()
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $service = new \App\Services\MillKpiService();
        $result = $service->hitung(2026, 8);

        $this->assertEquals(99.32, round($result['tbs_proses']['achievement'], 2));
        $this->assertEquals(97.29, round($result['kapasitas']['achievement'], 2));
        $this->assertEquals(111.26, round($result['biaya']['achievement'], 2));
        $this->assertEquals(99.12, round($result['uf_commercial']['achievement'], 2));
        $this->assertEquals(97.51, round($result['oer']['achievement'], 2));
        $this->assertEquals(98.76, round($result['ker']['achievement'], 2));
        $this->assertEquals(102.64, round($result['alb']['achievement'], 2));
        $this->assertEquals(100.08, round($result['oil_losses']['achievement'], 2));
        $this->assertEquals(100.76, round($result['kernel_losses']['achievement'], 2));
    }

    public function test_null_value_returns_null_achievement()
    {
        \App\Models\KpiPeriode::create([
            'tipe' => 'realisasi',
            'tahun' => 2026,
            'bulan' => 9,
            'biaya' => null, // null biaya
        ]);

        \App\Models\KpiPeriode::create([
            'tipe' => 'anggaran',
            'tahun' => 2026,
            'bulan' => 9,
            'biaya' => 70,
        ]);

        $service = new \App\Services\MillKpiService();
        $result = $service->hitung(2026, 9);

        $this->assertNull($result['biaya']['achievement']);
    }

    public function test_simpan_ulang_tidak_membuat_dobel()
    {
        $admin = \App\Models\User::factory()->create(['role' => 'admin']);

        $data = [
            'tahun' => 2026,
            'bulan' => 10,
            'realisasi_tbs_kg' => 1000,
        ];

        $this->actingAs($admin)->post(route('input.store'), $data);
        $this->actingAs($admin)->post(route('input.store'), $data);

        $count = \App\Models\KpiPeriode::where('tahun', 2026)->where('bulan', 10)->count();
        $this->assertEquals(2, $count); // 1 for realisasi, 1 for anggaran (even if nulls are created)
    }

    public function test_viewer_ditolak_di_input_data()
    {
        $viewer = \App\Models\User::factory()->create(['role' => 'viewer']);
        $response = $this->actingAs($viewer)->get(route('input.index'));
        $response->assertStatus(403);
    }
}
