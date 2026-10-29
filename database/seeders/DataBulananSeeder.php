<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DataBulanan;

class DataBulananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DATA CONTOH
        DataBulanan::create([
            'tipe' => 'realisasi',
            'tahun' => 2026,
            'bulan' => 8,
            'tbs_kg' => 293245354,
            'cpo_kg' => 60057489,
            'pk_kg' => 14033236,
            'jam_olah' => 3320.0,
            'jam_komersial' => 4001.6,
            'oil_losses_pct' => 1.277,
            'kernel_losses_pct' => 0.131,
            'alb_pct' => 3.56,
            'biaya_total_rp' => 0,
        ]);

        DataBulanan::create([
            'tipe' => 'anggaran',
            'tahun' => 2026,
            'bulan' => 8,
            'tbs_kg' => 295942461,
            'cpo_kg' => 61899629,
            'pk_kg' => 14353210,
            'jam_olah' => 3288.2,
            'jam_komersial' => 4000.0,
            'oil_losses_pct' => 1.278,
            'kernel_losses_pct' => 0.132,
            'alb_pct' => 3.50,
            'biaya_total_rp' => 0,
        ]);
    }
}
