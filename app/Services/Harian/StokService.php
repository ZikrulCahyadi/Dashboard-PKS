<?php
namespace App\Services\Harian;

use Illuminate\Support\Facades\DB;
use App\Models\StokTangkiHarian;
use App\Models\StokSiloHarian;
use App\Models\Pengiriman;

class StokService
{
    public static function getProduksi($tanggal, $tbs_diolah)
    {
        $peralihan = DB::table('saldo_awals')->first();
        if (!$peralihan || $tanggal < $peralihan->tanggal_peralihan) return null;

        // CPO
        $stok_akhir_cpo = StokTangkiHarian::where('tanggal', $tanggal)->whereHas('tangki', function($q) {
            $q->where('masuk_stok', true);
        })->sum('stok_kg');

        // PK
        $stok_akhir_pk = StokSiloHarian::where('tanggal', $tanggal)->whereHas('silo', function($q) {
            $q->where('masuk_stok', true);
        })->sum('stok_kg');

        if ($stok_akhir_cpo == 0 && $stok_akhir_pk == 0) {
            return ['produksi_cpo' => null, 'produksi_pk' => null, 'oer' => null, 'ker' => null];
        }

        // Cari stok sebelumnya yang valid
        $prev_cpo = self::getPrevStok($tanggal, 'cpo', $peralihan);
        $prev_pk = self::getPrevStok($tanggal, 'pk', $peralihan);

        // Pengiriman antara prev_date dan tanggal (inklusif tanggal ini)
        $kirim_cpo = Pengiriman::where('produk', 'CPO')->where('tanggal', '>', $prev_cpo['date'])->where('tanggal', '<=', $tanggal)->sum('jumlah_kg');
        $kirim_pk = Pengiriman::where('produk', 'PK')->where('tanggal', '>', $prev_pk['date'])->where('tanggal', '<=', $tanggal)->sum('jumlah_kg');

        $prod_cpo = ($stok_akhir_cpo > 0) ? ($stok_akhir_cpo - $prev_cpo['stok'] + $kirim_cpo) : null;
        $prod_pk = ($stok_akhir_pk > 0) ? ($stok_akhir_pk - $prev_pk['stok'] + $kirim_pk) : null;

        $oer = ($prod_cpo !== null && $tbs_diolah > 0) ? ($prod_cpo / $tbs_diolah) * 100 : null;
        $ker = ($prod_pk !== null && $tbs_diolah > 0) ? ($prod_pk / $tbs_diolah) * 100 : null;

        return [
            'stok_awal_cpo' => $prev_cpo['stok'],
            'pengiriman_cpo' => $kirim_cpo,
            'stok_akhir_cpo' => $stok_akhir_cpo,
            'produksi_cpo' => $prod_cpo,
            'oer' => $oer,
            
            'stok_awal_pk' => $prev_pk['stok'],
            'pengiriman_pk' => $kirim_pk,
            'stok_akhir_pk' => $stok_akhir_pk,
            'produksi_pk' => $prod_pk,
            'ker' => $ker,
        ];
    }

    private static function getPrevStok($tanggal, $jenis, $peralihan)
    {
        $curr = date('Y-m-d', strtotime($tanggal . ' -1 day'));
        while ($curr >= $peralihan->tanggal_peralihan) {
            if ($jenis == 'cpo') {
                $s = StokTangkiHarian::where('tanggal', $curr)->whereHas('tangki', function($q){$q->where('masuk_stok',true);})->sum('stok_kg');
            } else {
                $s = StokSiloHarian::where('tanggal', $curr)->whereHas('silo', function($q){$q->where('masuk_stok',true);})->sum('stok_kg');
            }
            if ($s > 0) return ['date' => $curr, 'stok' => $s];
            $curr = date('Y-m-d', strtotime($curr . ' -1 day'));
        }
        
        // If reached peralihan
        $date_peralihan_min_1 = date('Y-m-d', strtotime($peralihan->tanggal_peralihan . ' -1 day'));
        if ($jenis == 'cpo') return ['date' => $date_peralihan_min_1, 'stok' => clone $peralihan->cpo_kg ?? 0];
        return ['date' => $date_peralihan_min_1, 'stok' => clone $peralihan->pk_kg ?? 0];
    }
}
