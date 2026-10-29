<?php

namespace App\Services;

use App\Models\Tangki;
use App\Models\KalibrasiTangki;
use App\Models\FaktorSuhu;
use App\Models\Silo;
use App\Models\KalibrasiSilo;
use Exception;

class KalibrasiService
{
    /**
     * Menghitung volume tangki berdasarkan tinggi (cm) dengan interpolasi linear
     */
    public function volumeTangki($kodeTangki, $tinggiCm)
    {
        if (empty($tinggiCm) || $tinggiCm <= 0) {
            return 0.0;
        }

        $tangki = Tangki::where('kode', $kodeTangki)->first();
        if (!$tangki) {
            throw new Exception("Tangki dengan kode {$kodeTangki} tidak ditemukan.");
        }

        $lantai = KalibrasiTangki::where('tangki_id', $tangki->id)
            ->where('tinggi_cm', '<=', $tinggiCm)
            ->orderBy('tinggi_cm', 'desc')
            ->first();

        $berikutnya = KalibrasiTangki::where('tangki_id', $tangki->id)
            ->where('tinggi_cm', '>', $tinggiCm)
            ->orderBy('tinggi_cm', 'asc')
            ->first();

        if (!$lantai) {
            // Jika tinggi di bawah data terendah
            return 0.0;
        }

        if (!$berikutnya) {
            // Jika tinggi sama dengan atau melebihi tinggi tertinggi
            return (float) $lantai->volume_liter;
        }

        // Interpolasi
        $v1 = (float) $lantai->volume_liter;
        $v2 = (float) $berikutnya->volume_liter;
        $h1 = (float) $lantai->tinggi_cm;
        $h2 = (float) $berikutnya->tinggi_cm;

        return $v1 + ($tinggiCm - $h1) / ($h2 - $h1) * ($v2 - $v1);
    }

    /**
     * Mencari berat jenis tangki berdasarkan suhu (C) dengan interpolasi linear
     */
    public function beratJenisTangki($kodeTangki, $suhuC)
    {
        $tangki = Tangki::where('kode', $kodeTangki)->first();
        if (!$tangki) {
            throw new Exception("Tangki dengan kode {$kodeTangki} tidak ditemukan.");
        }

        $exact = FaktorSuhu::where('tangki_id', $tangki->id)
            ->where('suhu_c', $suhuC)
            ->first();

        if ($exact) {
            return (float) $exact->berat_jenis;
        }

        $lantai = FaktorSuhu::where('tangki_id', $tangki->id)
            ->where('suhu_c', '<', $suhuC)
            ->orderBy('suhu_c', 'desc')
            ->first();

        $berikutnya = FaktorSuhu::where('tangki_id', $tangki->id)
            ->where('suhu_c', '>', $suhuC)
            ->orderBy('suhu_c', 'asc')
            ->first();

        if (!$lantai || !$berikutnya) {
            throw new Exception("Suhu {$suhuC} C di luar rentang tabel kalibrasi suhu tangki {$kodeTangki}.");
        }

        $b1 = (float) $lantai->berat_jenis;
        $b2 = (float) $berikutnya->berat_jenis;
        $t1 = (float) $lantai->suhu_c;
        $t2 = (float) $berikutnya->suhu_c;

        return $b1 + ($suhuC - $t1) / ($t2 - $t1) * ($b2 - $b1);
    }

    /**
     * Menghitung stok tangki dalam KG
     */
    public function stokTangkiKg($kodeTangki, $tinggiCm, $suhuC)
    {
        $volume = $this->volumeTangki($kodeTangki, $tinggiCm);
        if ($volume == 0) return 0;
        
        $beratJenis = $this->beratJenisTangki($kodeTangki, $suhuC);
        
        return round($volume * $beratJenis);
    }

    /**
     * Menghitung berat silo (kg) berdasarkan tinggi (cm) dengan interpolasi linear
     */
    public function beratSilo($kodeSilo, $tinggiCm)
    {
        if (empty($tinggiCm) || $tinggiCm <= 0) {
            return 0.0;
        }

        $silo = Silo::where('kode', $kodeSilo)->first();
        if (!$silo) {
            throw new Exception("Silo dengan kode {$kodeSilo} tidak ditemukan.");
        }

        $lantai = KalibrasiSilo::where('silo_id', $silo->id)
            ->where('tinggi_cm', '<=', $tinggiCm)
            ->orderBy('tinggi_cm', 'desc')
            ->first();

        $berikutnya = KalibrasiSilo::where('silo_id', $silo->id)
            ->where('tinggi_cm', '>', $tinggiCm)
            ->orderBy('tinggi_cm', 'asc')
            ->first();

        if (!$lantai) {
            return 0.0;
        }

        if (!$berikutnya) {
            return (float) $lantai->berat_kg;
        }

        // Interpolasi
        $w1 = (float) $lantai->berat_kg;
        $w2 = (float) $berikutnya->berat_kg;
        $h1 = (float) $lantai->tinggi_cm;
        $h2 = (float) $berikutnya->tinggi_cm;

        return $w1 + ($tinggiCm - $h1) / ($h2 - $h1) * ($w2 - $w1);
    }
}
