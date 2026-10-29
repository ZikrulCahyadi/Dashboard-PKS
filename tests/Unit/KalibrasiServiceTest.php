<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\KalibrasiService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;

class KalibrasiServiceTest extends TestCase
{
    protected $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new KalibrasiService();
    }

    public function test_volume_tangki_interpolasi()
    {
        // 0.5 cm
        $vol = $this->service->volumeTangki('ST-1', 0.5);
        $this->assertEqualsWithDelta(134335.5, $vol, 0.01);
        
        // 1 cm
        $vol = $this->service->volumeTangki('ST-1', 1);
        $this->assertEqualsWithDelta(136071, $vol, 0.01);

        // 0 cm
        $vol = $this->service->volumeTangki('ST-1', 0);
        $this->assertEquals(0, $vol);
    }

    public function test_berat_jenis_tangki_interpolasi()
    {
        // exact
        $bj = $this->service->beratJenisTangki('ST-1', 50);
        $this->assertEqualsWithDelta(0.8893, $bj, 0.0001);

        // interpolated
        $bj = $this->service->beratJenisTangki('ST-1', 30);
        $this->assertEqualsWithDelta(0.90137221, $bj, 0.00000001);
    }

    public function test_berat_jenis_tangki_out_of_bounds_throws_exception()
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Suhu 100 C di luar rentang tabel kalibrasi suhu tangki ST-1.");
        
        $this->service->beratJenisTangki('ST-1', 100);
    }

    public function test_berat_silo_interpolasi()
    {
        $berat = $this->service->beratSilo('NS-1', 1);
        $this->assertEqualsWithDelta(932.4409, $berat, 0.0001);
    }
}
