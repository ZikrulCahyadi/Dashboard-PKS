<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\MetrikHistoris;
use App\Models\NilaiHistoris;

class AnalisisFeatureTest extends TestCase
{
    // Note: We are not using RefreshDatabase because we want to test the seeded real data

    public function test_seeder_counts()
    {
        $this->assertEquals(33, MetrikHistoris::count(), "Seeder harus menghasilkan 33 metrik");
        $this->assertEquals(752, NilaiHistoris::count(), "Seeder harus menghasilkan 752 nilai");
    }

    public function test_endpoint_sebaran_returns_correct_data()
    {
        $user = User::factory()->create(['role' => 'viewer']);
        $response = $this->actingAs($user)->get('/analisis/sebaran?json=1&tahun=2026');
        $response->assertStatus(200);

        $data = $response->json();
        $this->assertCount(10, $data, "Endpoint sebaran harus mengembalikan 10 metrik");

        // Cari metrik tbs_olah
        $tbsOlah = collect($data)->firstWhere('kode', 'tbs_olah');
        $this->assertNotNull($tbsOlah);

        // TBS olah real 2026 bulan 9 = 25368.112 (index 8 = September)
        $this->assertEquals(25368.112, $tbsOlah['series']['real_2026'][8]);
        
        // Cek FFA CPO real 2026 bulan 8 = 3.4107
        $ffaCpo = collect($data)->firstWhere('kode', 'ffa_cpo');
        $this->assertEquals(3.4107, $ffaCpo['series']['real_2026'][7]);

        // Kapasitas pabrik real 2026 bulan 1 = 91.1134
        $kapasitas = collect($data)->firstWhere('kode', 'kapasitas_pabrik');
        $this->assertEquals(91.1134, $kapasitas['series']['real_2026'][0]);

        // Cek bulan tanpa data (misal bulan 12 tahun 2026) harus null
        $this->assertNull($tbsOlah['series']['real_2026'][11], "Bulan tanpa data harus mengembalikan null");
    }

    public function test_viewer_access_control()
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        $admin = User::factory()->create(['role' => 'admin']);

        // Viewer bisa akses analisis
        $this->actingAs($viewer)->get('/analisis/sebaran')->assertStatus(200);
        
        // Viewer dilarang akses impor (403)
        $this->actingAs($viewer)->get('/impor-historis')->assertStatus(403);
        $this->actingAs($viewer)->post('/impor-historis')->assertStatus(403);

        // Admin bisa akses impor
        $this->actingAs($admin)->get('/impor-historis')->assertStatus(200);
    }
}
