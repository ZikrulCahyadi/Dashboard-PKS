<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\KpiPeriode;

class DashboardFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_viewer_dashboard_tanpa_tren_jika_data_kurang()
    {
        $viewer = User::factory()->create(['role' => 'viewer']);
        
        // Insert only 1 month data
        KpiPeriode::create(['tipe' => 'realisasi', 'tahun' => date('Y'), 'bulan' => 1, 'tbs_kg' => 200000]); 
        
        $response = $this->actingAs($viewer)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertDontSee('Tren Kinerja Bulanan');
        $response->assertDontSee('<canvas id="trendChart"', false);
    }

    public function test_admin_dashboard_dengan_tren_jika_data_cukup()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $tahun = date('Y');
        // Insert 2 months data
        KpiPeriode::create(['tipe' => 'realisasi', 'tahun' => $tahun, 'bulan' => 1, 'tbs_kg' => 200000]); 
        KpiPeriode::create(['tipe' => 'realisasi', 'tahun' => $tahun, 'bulan' => 2, 'tbs_kg' => 250000]); 
        
        $response = $this->actingAs($admin)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertSee('Tren Kinerja Bulanan');
        $response->assertSee('<canvas id="trendChart"', false);
        
        // Ensure no old charts
        $response->assertDontSee('Tren Achievement Semua Indikator');
        $response->assertDontSee('Tren Realisasi vs Anggaran per Indikator');
    }


}
