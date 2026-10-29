<?php
namespace App\Services\Harian;

use Illuminate\Support\Facades\DB;
use App\Models\PenerimaanTbs;
use App\Models\ShiftHarian;
use App\Models\ShiftPress;
use App\Models\Pengaturan;

class ProsesHarianService
{
    public static function hitungDurasi($masuk, $pulang)
    {
        if (!$masuk || !$pulang) return 0;
        $m = strtotime($masuk);
        $p = strtotime($pulang);
        if ($p < $m) {
            return 24 + (($p - $m) / 3600);
        }
        return ($p - $m) / 3600;
    }

    public static function getHarian($tanggal)
    {
        // Get peralihan
        $peralihan = DB::table('saldo_awals')->first();
        if (!$peralihan || $tanggal < $peralihan->tanggal_peralihan) return null;

        $shifts = ShiftHarian::where('tanggal', $tanggal)->get();
        
        $jam_shift = 0;
        $jam_olah = 0;
        $jam_down_time = 0;
        $lori_diolah = 0;
        $lori_balance = 0;

        $mode_hm = Pengaturan::where('key', 'jam_olah_mode')->value('value') === 'HM';
        $faktor_hm = (float) Pengaturan::where('key', 'faktor_hm')->value('value') ?? 1;

        foreach ($shifts as $s) {
            $durasi = self::hitungDurasi($s->jam_masuk, $s->jam_pulang);
            $jam_shift += $durasi;
            
            $cbc = self::hitungDurasi($s->cbc_start, $s->cbc_stop);
            $hm_total = ($s->hm_akhir && $s->hm_awal) ? ($s->hm_akhir - $s->hm_awal) : 0;
            
            if ($mode_hm) {
                $olah = ($hm_total * $faktor_hm) + ($s->jam_down_time ?? 0);
            } else {
                $olah = $cbc;
            }
            $jam_olah += $olah;
            
            $jam_down_time += ($s->down_time ?? 0) + ($s->jam_down_time ?? 0); // Simplified
            $lori_diolah += $s->lori_diolah ?? 0;
            $lori_balance += ($s->sisa_loading_ramp ?? 0) + ($s->sisa_dalam_lori ?? 0) + ($s->sisa_di_lantai ?? 0);
        }

        $jam_press = 0;
        $presses = ShiftPress::where('tanggal', $tanggal)->get();
        foreach ($presses as $p) {
            if ($p->hm_akhir && $p->hm_awal) {
                $jam_press += ($p->hm_akhir - $p->hm_awal);
            }
        }

        $jam_tidak_produktif = max(0, $jam_shift - $jam_olah);
        
        // TBS
        $penerimaan = PenerimaanTbs::where('tanggal', $tanggal)->sum('berat_kg');
        
        // Stok Awal TBS
        $stok_awal = self::getStokAwalTbs($tanggal, $peralihan);
        $persediaan = $stok_awal + $penerimaan;
        
        $total_lori = $lori_diolah + $lori_balance;
        $berat_rata_lori = $total_lori > 0 ? $persediaan / $total_lori : 0;
        $tbs_diolah = round($lori_diolah * $berat_rata_lori, 0);
        
        $stok_akhir = max(0, $persediaan - $tbs_diolah);
        
        $kapasitas_olah = ($jam_olah > 0) ? ($tbs_diolah / 1000) / $jam_olah : null;
        $kapasitas_press = ($jam_press > 0) ? ($tbs_diolah / 1000) / $jam_press : null;

        return [
            'stok_awal' => $stok_awal,
            'penerimaan' => $penerimaan,
            'persediaan' => $persediaan,
            'lori_diolah' => $lori_diolah,
            'lori_balance' => $lori_balance,
            'berat_rata_lori' => $berat_rata_lori,
            'tbs_diolah' => $tbs_diolah,
            'stok_akhir' => $stok_akhir,
            'jam_shift' => $jam_shift,
            'jam_olah' => $jam_olah,
            'jam_press' => $jam_press,
            'jam_tidak_produktif' => $jam_tidak_produktif,
            'jam_down_time' => $jam_down_time,
            'kapasitas_olah' => $kapasitas_olah,
            'kapasitas_press' => $kapasitas_press
        ];
    }

    private static function getStokAwalTbs($tanggal, $peralihan)
    {
        if ($tanggal == $peralihan->tanggal_peralihan) {
            return $peralihan->stok_tbs_kg ?? 0;
        }
        
        // Walk forward from peralihan up to yesterday
        $current = $peralihan->tanggal_peralihan;
        $stok = $peralihan->stok_tbs_kg ?? 0;
        
        while ($current < $tanggal) {
            $penerimaan = PenerimaanTbs::where('tanggal', $current)->sum('berat_kg');
            $persediaan = $stok + $penerimaan;
            
            $shifts = ShiftHarian::where('tanggal', $current)->get();
            $lori_diolah = $shifts->sum('lori_diolah');
            $lori_balance = $shifts->sum(function($s) {
                return ($s->sisa_loading_ramp ?? 0) + ($s->sisa_dalam_lori ?? 0) + ($s->sisa_di_lantai ?? 0);
            });
            
            $total_lori = $lori_diolah + $lori_balance;
            $berat_rata_lori = $total_lori > 0 ? $persediaan / $total_lori : 0;
            $tbs_diolah = round($lori_diolah * $berat_rata_lori, 0);
            
            $stok = max(0, $persediaan - $tbs_diolah);
            
            $current = date('Y-m-d', strtotime($current . ' +1 day'));
        }
        return $stok;
    }
}
