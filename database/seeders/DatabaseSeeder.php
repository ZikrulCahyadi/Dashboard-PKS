<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@admin.com')],
            [
                'name' => 'Admin User',
                'password' => \Hash::make(env('ADMIN_PASSWORD', 'password')),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // DATA CONTOH - Agustus 2026
        \App\Models\KpiPeriode::updateOrCreate(
            ['tipe' => 'realisasi', 'tahun' => 2026, 'bulan' => 8],
            [
                'tbs_kg' => 293245000,
                'kapasitas' => 87.56,
                'biaya' => 66.71,
                'uf_commercial' => 81.5,
                'oer' => 20.37,
                'ker' => 4.79,
                'alb' => 3.41,
                'oil_losses' => 1.277,
                'kernel_losses' => 0.131,
                'keterangan' => 'DATA CONTOH'
            ]
        );

        \App\Models\KpiPeriode::updateOrCreate(
            ['tipe' => 'anggaran', 'tahun' => 2026, 'bulan' => 8],
            [
                'tbs_kg' => 295242000,
                'kapasitas' => 90,
                'biaya' => 74.22,
                'uf_commercial' => 82.22,
                'oer' => 20.89,
                'ker' => 4.85,
                'alb' => 3.50,
                'oil_losses' => 1.278,
                'kernel_losses' => 0.132,
                'keterangan' => 'DATA CONTOH'
            ]
        );
    }
}
