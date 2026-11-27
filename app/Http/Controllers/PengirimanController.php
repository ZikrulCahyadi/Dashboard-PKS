<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengiriman;
use App\Models\LphBaris;
use App\Models\LphUpload;
use Carbon\Carbon;

class PengirimanController extends Controller
{
    public function index(Request $request)
    {
        $availableDates = \Illuminate\Support\Facades\Cache::remember('pengiriman_available_dates', 3600, function() {
            return LphUpload::orderBy('tanggal', 'desc')->pluck('tanggal')->toArray();
        });
        $selectedDate = $request->input('tanggal', $availableDates[0] ?? null);

        $upload = $selectedDate ? LphUpload::where('tanggal', $selectedDate)->first() : null;

        // Rentang tanggal dari awal bulan sampai tanggal laporan yang dipilih
        if ($selectedDate) {
            $selCarbon = Carbon::parse($selectedDate);
            $startDate = $selCarbon->copy()->startOfMonth()->format('Y-m-d');
            $endDate = $selCarbon->format('Y-m-d');
        } else {
            $startDate = null;
            $endDate = null;
        }

        // Data pengiriman periode s.d. tanggal laporan
        $queryBase = Pengiriman::query();
        if ($upload && $startDate && $endDate) {
            $queryBase->where('upload_id', $upload->id);
            $queryBase->whereBetween('tanggal_kirim', [$startDate, $endDate]);
        } else {
            // Jika upload belum ada untuk tanggal tersebut
            $queryBase->whereRaw('1 = 0');
        }

        // 1. Data untuk Ringkasan Produk & LPH Cross-Check
        $allPeriodItems = (clone $queryBase)->get();

        // LPH Section III reference values
        $lphCpoKg = 0;
        $lphPkKg = 0;
        $lphCangkangKg = 0;

        if ($upload) {
            $barisCpo = LphBaris::where('upload_id', $upload->id)->where('baris_excel', 247)->first();
            $barisPk = LphBaris::where('upload_id', $upload->id)->where('baris_excel', 250)->first();
            $barisCangkang = LphBaris::where('upload_id', $upload->id)->where('baris_excel', 257)->first();

            $lphCpoKg = $barisCpo ? (float)$barisCpo->sd_hari_ini : 0;
            $lphPkKg = $barisPk ? (float)$barisPk->sd_hari_ini : 0;
            $lphCangkangKg = $barisCangkang ? (float)$barisCangkang->sd_hari_ini : 0;
        }

        $ringkasan = [];
        $produkMeta = [
            'CPO' => ['label' => 'CPO (Crude Palm Oil)', 'color' => '#12544F', 'lph_kg' => $lphCpoKg],
            'PK'  => ['label' => 'PK (Palm Kernel)', 'color' => '#1b7069', 'lph_kg' => $lphPkKg],
            'CANGKANG' => ['label' => 'Cangkang', 'color' => '#b45309', 'lph_kg' => $lphCangkangKg],
        ];

        foreach ($produkMeta as $pKey => $meta) {
            $pItems = $allPeriodItems->where('produk', $pKey);
            $totalKg = (float)$pItems->sum('jumlah_kg');
            $totalTon = $totalKg / 1000;
            $jumlahTruk = $pItems->count();

            // Khusus Cangkang: LPH Seksi III (baris 257) mencatat Total Pengeluaran Cangkang Pabrik
            // yang mencakup:
            // 1. Pengiriman Truk ke Pembeli (Dijual) = tercatat di Detail_Kirim (894.650 kg)
            // 2. Konsumsi Bahan Bakar Boiler Pabrik = tercatat di By_Product baris 89 (444.500 kg)
            // Total LPH baris 257 = 1.339.150 kg.
            $boilerKg = 0;
            if ($pKey === 'CANGKANG' && $meta['lph_kg'] > 0) {
                if ($totalKg <= $meta['lph_kg']) {
                    $boilerKg = $meta['lph_kg'] - $totalKg;
                    $selisihKg = 0.0;
                    $isCocok = true;
                } else {
                    $boilerKg = 0.0;
                    $selisihKg = $totalKg - $meta['lph_kg'];
                    $isCocok = false;
                }
            } else {
                $selisihKg = abs($totalKg - $meta['lph_kg']);
                $isCocok = $selisihKg < 1.0;
            }

            $ringkasan[$pKey] = [
                'key' => $pKey,
                'label' => $meta['label'],
                'color' => $meta['color'],
                'total_kg' => $totalKg,
                'total_ton' => $totalTon,
                'jumlah_truk' => $jumlahTruk,
                'lph_kg' => $meta['lph_kg'],
                'lph_ton' => $meta['lph_kg'] / 1000,
                'boiler_kg' => $boilerKg,
                'boiler_ton' => $boilerKg / 1000,
                'selisih_kg' => $selisihKg,
                'is_cocok' => $isCocok,
            ];
        }

        // 2. Data Grafik Batang Pengiriman per Tanggal (Ton)
        // Kelompokkan per tanggal_kirim (format Y-m-d)
        $chartDates = [];
        if ($startDate && $endDate) {
            $currentD = Carbon::parse($startDate);
            $endD = Carbon::parse($endDate);
            while ($currentD->lte($endD)) {
                $chartDates[] = $currentD->format('Y-m-d');
                $currentD->addDay();
            }
        }

        $groupedByDateProd = $allPeriodItems->groupBy(function($item) {
            return ($item->tanggal_kirim ? Carbon::parse($item->tanggal_kirim)->format('Y-m-d') : '') . '_' . $item->produk;
        });

        $chartSeries = [
            'SEMUA' => [],
            'CPO' => [],
            'PK' => [],
            'CANGKANG' => []
        ];

        foreach ($chartDates as $dStr) {
            $dayItems = $allPeriodItems->filter(function($i) use ($dStr) {
                return $i->tanggal_kirim && Carbon::parse($i->tanggal_kirim)->format('Y-m-d') === $dStr;
            });

            $tonSemua = $dayItems->sum('jumlah_kg') / 1000;
            $tonCpo = $dayItems->where('produk', 'CPO')->sum('jumlah_kg') / 1000;
            $tonPk = $dayItems->where('produk', 'PK')->sum('jumlah_kg') / 1000;
            $tonCangkang = $dayItems->where('produk', 'CANGKANG')->sum('jumlah_kg') / 1000;

            $chartSeries['SEMUA'][] = round($tonSemua, 2);
            $chartSeries['CPO'][] = round($tonCpo, 2);
            $chartSeries['PK'][] = round($tonPk, 2);
            $chartSeries['CANGKANG'][] = round($tonCangkang, 2);
        }

        // Label tanggal singkatan Indonesia: misal '01 Sep', '02 Sep'
        $bulanShort = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        $chartLabels = array_map(function($dStr) use ($bulanShort) {
            $c = Carbon::parse($dStr);
            return $c->format('d') . ' ' . ($bulanShort[$c->month] ?? $c->format('M'));
        }, $chartDates);

        // 3. Tabel Rekap per Kontrak
        $kontrakGroups = $allPeriodItems->groupBy('no_kontrak');
        $rekapKontrak = [];
        foreach ($kontrakGroups as $kontrakNo => $items) {
            $kontrakLabel = $kontrakNo ?: '(Tanpa No Kontrak)';
            $produk = $items->first()->produk ?? '-';
            $truk = $items->count();
            $totKg = (float)$items->sum('jumlah_kg');
            $totTon = $totKg / 1000;

            // Rata-rata ALB tertimbang: sum(jumlah_kg * alb) / sum(jumlah_kg)
            // ALB hanya untuk CPO dan PK
            $avgAlb = null;
            if (in_array($produk, ['CPO', 'PK']) && $totKg > 0) {
                $weightedAlbSum = $items->sum(function($it) {
                    return ((float)$it->jumlah_kg) * ((float)($it->alb ?? 0));
                });
                $avgAlb = $weightedAlbSum / $totKg;
            }

            $rekapKontrak[] = [
                'kontrak' => $kontrakLabel,
                'produk' => $produk,
                'jumlah_truk' => $truk,
                'total_kg' => $totKg,
                'total_ton' => $totTon,
                'avg_alb' => $avgAlb,
            ];
        }

        // Urutkan rekap kontrak berdasarkan total ton terbanyak
        usort($rekapKontrak, function($a, $b) {
            return $b['total_ton'] <=> $a['total_ton'];
        });

        // 4. Tabel Detail Truk dengan Filter & Paginasi 50
        $detailQuery = (clone $queryBase);

        if ($request->filled('filter_produk')) {
            $detailQuery->where('produk', $request->filter_produk);
        }
        if ($request->filled('filter_tanggal')) {
            $detailQuery->whereDate('tanggal_kirim', $request->filter_tanggal);
        }
        if ($request->filled('filter_kontrak')) {
            $detailQuery->where('no_kontrak', $request->filter_kontrak);
        }
        if ($request->filled('search')) {
            $term = '%' . trim($request->search) . '%';
            $detailQuery->where(function($q) use ($term) {
                $q->where('no_polisi', 'like', $term)
                  ->orWhere('no_do', 'like', $term);
            });
        }

        $detailTruk = $detailQuery
            ->orderBy('tanggal_kirim', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(50)
            ->withQueryString();

        // Filter dropdown options
        $filterKontrakList = $allPeriodItems->pluck('no_kontrak')->unique()->filter()->values();
        $filterTanggalList = $allPeriodItems->pluck('tanggal_kirim')->unique()->filter()->sort()->values();

        return view('pengiriman.index', compact(
            'availableDates',
            'selectedDate',
            'startDate',
            'endDate',
            'upload',
            'ringkasan',
            'chartLabels',
            'chartSeries',
            'rekapKontrak',
            'detailTruk',
            'filterKontrakList',
            'filterTanggalList'
        ));
    }
}
