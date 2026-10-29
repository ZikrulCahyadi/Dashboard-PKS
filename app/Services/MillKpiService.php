<?php
namespace App\Services;

use App\Models\LphIndikator;
use App\Models\BiayaBulanan;
use Carbon\Carbon;

class MillKpiService
{
    protected $indicators = [
        'tbs_proses'    => ['label' => 'TBS Proses', 'satuan' => 'Ton', 'type' => 'ton_bulat'],
        'kapasitas'     => ['label' => 'Kapasitas', 'satuan' => 'Ton/Jam', 'type' => 'decimal_2'],
        'biaya'         => ['label' => 'Biaya', 'satuan' => 'Rp/Kg TBS', 'type' => 'decimal_2'],
        'uf_commercial' => ['label' => 'UF Commercial', 'satuan' => '%', 'type' => 'decimal_2'],
        'oer'           => ['label' => 'OER', 'satuan' => '%', 'type' => 'decimal_2'],
        'ker'           => ['label' => 'KER', 'satuan' => '%', 'type' => 'decimal_2'],
        'alb'           => ['label' => 'ALB', 'satuan' => '%', 'type' => 'decimal_2'],
        'oil_losses'    => ['label' => 'Oil Losses', 'satuan' => '%', 'type' => 'decimal_3'],
        'kernel_losses' => ['label' => 'Kernel Losses', 'satuan' => '%', 'type' => 'decimal_3'],
    ];

        public function getDashboardData($tanggalStr)
    {
        if (!$tanggalStr) {
            $result = [];
            foreach ($this->indicators as $key => $meta) {
                $result[$key] = [
                    'label' => $meta['label'],
                    'satuan' => $meta['satuan'],
                    'realisasi' => null,
                    'anggaran' => null,
                    'achievement' => null
                ];
            }
            return [
                'title' => 'Belum Ada Data Laporan',
                'has_data' => false,
                'indicators' => $result,
                'charts' => [
                    'tbs_bulanan' => [],
                    'tbs_harian'  => [],
                    'oer_bulanan' => [],
                    'ker_bulanan' => [],
                    'kapasitas_bulanan' => [],
                    'uf_bulanan' => [],
                ]
            ];
        }

        $tanggal = Carbon::parse($tanggalStr);
        $tahun = $tanggal->year;
        $bulan = $tanggal->month;

        $lphs = LphIndikator::where('tanggal', $tanggal->format('Y-m-d'))->get()->keyBy('kode');
        $biaya = BiayaBulanan::where('tahun', $tahun)->where('bulan', $bulan)->first();
        
        // Fallback: Hanya jika ada file upload MRP yang pernah diupload ke sistem
        if (!$biaya && \App\Models\MrpUpload::count() > 0) {
            $latestMrp = \App\Models\MrpUpload::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->first();
            if ($latestMrp) {
                $biaya = BiayaBulanan::where('tahun', $latestMrp->tahun)->where('bulan', $latestMrp->bulan)->first();
            }
        }

        $result = [];

        foreach ($this->indicators as $key => $meta) {
            $real = null;
            $ang = null;
            
            if ($key === 'biaya') {
                if ($biaya) {
                    $real = $biaya->realisasi;
                    $ang = $biaya->anggaran;
                }
            } else {
                if ($lphs->has($key)) {
                    $real = $lphs[$key]->realisasi;
                    $ang = $lphs[$key]->anggaran;
                }
            }

            $ach = null;
            if ($real !== null && $ang !== null && $ang > 0) {
                // Achievement calculation
                if (in_array($key, ['tbs_proses', 'kapasitas', 'uf_commercial', 'oer', 'ker'])) {
                    $ach = ($real / $ang) * 100;
                } else {
                    $ach = ($real > 0) ? ($ang / $real) * 100 : null;
                }
                $ach = round($ach, 2);
            }

            $result[$key] = [
                'label' => $meta['label'],
                'satuan' => $meta['satuan'],
                'realisasi' => $real,
                'anggaran' => $ang,
                'achievement' => $ach
            ];
        }

        // Title logic
        if ($tanggal->copy()->endOfMonth()->isSameDay($tanggal)) {
            $title = $tanggal->translatedFormat('F Y');
        } else {
            $title = "s.d. " . $tanggal->translatedFormat('d M Y');
        }

        // Fetch Trend Data for Charts
        $trens = \App\Models\LphTren::where('tanggal', $tanggalStr)->get();
        
        $bulanNama = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        
        // Ambil data anggaran resmi per bulan dari AnggaranBulanan jika ada
        $anggaranPerBulan = \App\Models\AnggaranBulanan::where('tahun', $tahun)
            ->selectRaw('bulan, sum(tbs_kg)/1000 as tbs_ton, (sum(cpo_kg)/nullif(sum(tbs_kg),0))*100 as oer, (sum(pk_kg)/nullif(sum(tbs_kg),0))*100 as ker')
            ->groupBy('bulan')
            ->get()
            ->keyBy('bulan');

        $formatBulanan = function($kode) use ($trens, $bulanNama, $tanggal, $result, $anggaranPerBulan) {
            $filtered = $trens->where('kode', $kode)->where('jenis', 'bulanan');

            $mMapRev = [
                'JAN' => 1, 'FEB' => 2, 'MAR' => 3, 'APR' => 4,
                'MAY' => 5, 'JUN' => 6, 'JUL' => 7, 'AUG' => 8,
                'SEP' => 9, 'OCT' => 10, 'NOV' => 11, 'DEC' => 12,
                'MEI' => 5, 'AGU' => 8, 'OKT' => 10, 'DES' => 12
            ];

            $byMonth = [];
            foreach ($filtered as $t) {
                $p = $t->periode;
                $bNum = null;
                if (is_numeric($p) && (int)$p >= 1 && (int)$p <= 12) {
                    $bNum = (int)$p;
                } elseif (isset($mMapRev[strtoupper(trim((string)$p))])) {
                    $bNum = $mMapRev[strtoupper(trim((string)$p))];
                }
                if ($bNum && $bNum <= 12) {
                    $byMonth[$bNum] = $t;
                }
            }

            $res = [];
            $maxBulan = $tanggal->month; // Batasi hanya sampai bulan laporan berjalan (hindari kolom total tahunan 473k)
            for ($m = 1; $m <= $maxBulan; $m++) {
                $pLabel = $bulanNama[$m];
                if ($m === $maxBulan && !$tanggal->copy()->endOfMonth()->isSameDay($tanggal)) {
                    $pLabel = $bulanNama[$m] . ' (s.d. ' . $tanggal->day . ')';
                }

                $t = $byMonth[$m] ?? null;
                $nilai = ($t && $t->nilai !== null && $t->nilai !== '') ? (float)$t->nilai : null;
                $ang = ($t && $t->anggaran) ? (float)$t->anggaran : null;

                if ($ang === null && $anggaranPerBulan->has($m)) {
                    if ($kode === 'tbs_proses') {
                        $ang = round($anggaranPerBulan[$m]->tbs_ton);
                    } elseif ($kode === 'oer') {
                        $ang = round($anggaranPerBulan[$m]->oer, 2);
                    } elseif ($kode === 'ker') {
                        $ang = round($anggaranPerBulan[$m]->ker, 2);
                    }
                }
                if ($kode === 'kapasitas' && ($ang === null || $ang == 0)) {
                    $ang = 90;
                }
                if ($ang === null && in_array($kode, ['alb', 'oil_losses', 'kernel_losses']) && isset($result[$kode]['anggaran'])) {
                    $ang = (float)$result[$kode]['anggaran'];
                }

                $res[] = [
                    'periode' => $pLabel,
                    'nilai' => $nilai,
                    'anggaran' => $ang
                ];
            }

            return $res;
        };

        $tbsHarianDb = $trens->where('kode', 'tbs_proses')->where('jenis', 'harian')->keyBy('periode');
        $tbsHarian = [];
        for ($d = 1; $d <= $tanggal->day; $d++) {
            $tbsHarian[] = [
                'periode' => (string)$d,
                'nilai' => $tbsHarianDb->has((string)$d) ? $tbsHarianDb[(string)$d]->nilai : null
            ];
        }

        $chartData = [
            'tbs_bulanan' => $formatBulanan('tbs_proses'),
            'tbs_harian'  => $tbsHarian,
            'oer_bulanan' => $formatBulanan('oer'),
            'ker_bulanan' => $formatBulanan('ker'),
            'kapasitas_bulanan' => $formatBulanan('kapasitas'),
            'uf_bulanan' => $formatBulanan('uf_commercial'),
            'alb_bulanan' => $formatBulanan('alb'),
            'oil_losses_bulanan' => $formatBulanan('oil_losses'),
            'kernel_losses_bulanan' => $formatBulanan('kernel_losses'),
        ];

        return [
            'title' => $title,
            'has_data' => true,
            'indicators' => $result,
            'charts' => $chartData
        ];
    }

    public function getDetailData($kode, $tanggalStr)
    {
        if (!isset($this->indicators[$kode])) return null;

        $tanggal = Carbon::parse($tanggalStr);
        
        // 1. Get Summary (Real, Ang, Ach, Selisih) same as dashboard
        $dashboardData = $this->getDashboardData($tanggalStr);
        $summary = $dashboardData['indicators'][$kode];
        
        $biayaData = null;

        // 2. Get Detail Rows
        if ($kode === 'biaya') {
            // Cari data biaya untuk tahun & bulan aktif, atau langsung gunakan data biaya dari file MRP yang di-upload
            $hasData = \App\Models\LaporanBiaya::where('tahun', $tanggal->year)
                ->where('bulan', $tanggal->month)->exists();
            
            $targetTahun = $hasData ? $tanggal->year : null;
            $targetBulan = $hasData ? $tanggal->month : null;

            if (!$hasData && \App\Models\MrpUpload::count() > 0) {
                $latest = \App\Models\MrpUpload::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->first();
                if ($latest) {
                    $targetTahun = $latest->tahun;
                    $targetBulan = $latest->bulan;
                }
            }

            if ($targetTahun && $targetBulan) {
                $stasiunItems = \App\Models\LaporanBiaya::where('tahun', $targetTahun)
                    ->where('bulan', $targetBulan)
                    ->where('kategori', 'stasiun')
                    ->orderBy('baris_excel')
                    ->get()
                    ->map(function($item) {
                        $real = (float)$item->rp_kg_real;
                        $ang = (float)$item->rp_kg_ang;
                        $sel = (float)$item->selisih;
                        $ach = ($real > 0 && $ang > 0) ? round(($ang / $real) * 100, 2) : null;
                        return (object) [
                            'kelompok' => 'Biaya Stasiun',
                            'label' => $item->nama,
                            'realisasi' => $real,
                            'anggaran' => $ang,
                            'selisih' => $sel,
                            'achievement' => $ach,
                            'realisasi_rp' => $item->realisasi,
                            'anggaran_rp' => $item->anggaran,
                            'selisih_rp' => ($item->realisasi !== null && $item->anggaran !== null) ? ($item->realisasi - $item->anggaran) : null,
                            'baris_excel' => $item->baris_excel,
                        ];
                    });

                $jenisBiayaItems = \App\Models\LaporanBiaya::where('tahun', $targetTahun)
                    ->where('bulan', $targetBulan)
                    ->where('kategori', 'jenis_biaya')
                    ->orderBy('baris_excel')
                    ->get()
                    ->map(function($item) {
                        $real = (float)$item->rp_kg_real;
                        $ang = (float)$item->rp_kg_ang;
                        $sel = (float)$item->selisih;
                        $ach = ($real > 0 && $ang > 0) ? round(($ang / $real) * 100, 2) : null;
                        return (object) [
                            'kelompok' => 'Biaya Langsung (Elemen)',
                            'label' => $item->nama,
                            'realisasi' => $real,
                            'anggaran' => $ang,
                            'selisih' => $sel,
                            'achievement' => $ach,
                            'realisasi_rp' => $item->realisasi,
                            'anggaran_rp' => $item->anggaran,
                            'selisih_rp' => ($item->realisasi !== null && $item->anggaran !== null) ? ($item->realisasi - $item->anggaran) : null,
                            'baris_excel' => $item->baris_excel,
                        ];
                    });

                $kartuRows = \App\Models\LaporanBiaya::where('tahun', $targetTahun)
                    ->where('bulan', $targetBulan)
                    ->where('kategori', 'kartu')
                    ->get()
                    ->keyBy('baris_excel');

                $kartuLangsung = $kartuRows->get(264) ?? $kartuRows->get(44) ?? $kartuRows->firstWhere('nama', 'Biaya Langsung PKS (Rp/kg TBS)') ?? $kartuRows->firstWhere('nama', 'Biaya Langsung PKS') ?? $kartuRows->first();

                // Subtotal Stasiun (equals Biaya Langsung PKS)
                $subtotalStasiun = (object) [
                    'label' => 'TOTAL BIAYA STASIUN',
                    'realisasi' => $kartuLangsung ? (float)$kartuLangsung->rp_kg_real : (float)$stasiunItems->sum('realisasi'),
                    'anggaran' => $kartuLangsung ? (float)$kartuLangsung->rp_kg_ang : (float)$stasiunItems->sum('anggaran'),
                    'selisih' => $kartuLangsung ? (float)$kartuLangsung->selisih : (float)($stasiunItems->sum('realisasi') - $stasiunItems->sum('anggaran')),
                    'achievement' => ($kartuLangsung && $kartuLangsung->achievement !== null) ? (float)$kartuLangsung->achievement : null,
                    'realisasi_rp' => $kartuLangsung ? $kartuLangsung->realisasi : $stasiunItems->sum('realisasi_rp'),
                    'anggaran_rp' => $kartuLangsung ? $kartuLangsung->anggaran : $stasiunItems->sum('anggaran_rp'),
                    'selisih_rp' => $kartuLangsung ? ($kartuLangsung->realisasi - $kartuLangsung->anggaran) : null,
                ];

                // Subtotal Jenis Biaya (equals Biaya Langsung PKS)
                $subtotalJenisBiaya = (object) [
                    'label' => 'TOTAL BIAYA LANGSUNG PKS',
                    'realisasi' => $kartuLangsung ? (float)$kartuLangsung->rp_kg_real : (float)$jenisBiayaItems->sum('realisasi'),
                    'anggaran' => $kartuLangsung ? (float)$kartuLangsung->rp_kg_ang : (float)$jenisBiayaItems->sum('anggaran'),
                    'selisih' => $kartuLangsung ? (float)$kartuLangsung->selisih : (float)($jenisBiayaItems->sum('realisasi') - $jenisBiayaItems->sum('anggaran')),
                    'achievement' => ($kartuLangsung && $kartuLangsung->achievement !== null) ? (float)$kartuLangsung->achievement : null,
                    'realisasi_rp' => $kartuLangsung ? $kartuLangsung->realisasi : $jenisBiayaItems->sum('realisasi_rp'),
                    'anggaran_rp' => $kartuLangsung ? $kartuLangsung->anggaran : $jenisBiayaItems->sum('anggaran_rp'),
                    'selisih_rp' => $kartuLangsung ? ($kartuLangsung->realisasi - $kartuLangsung->anggaran) : null,
                ];

                // Rekapitulasi Rows (Hanya Total Biaya Langsung PKS)
                $rekapRows = collect([
                    (object) [
                        'label' => 'TOTAL BIAYA LANGSUNG PKS (Operasional Stasiun)',
                        'badge' => 'Langsung',
                        'tipe' => 'langsung',
                        'realisasi' => $subtotalJenisBiaya->realisasi,
                        'anggaran' => $subtotalJenisBiaya->anggaran,
                        'selisih' => $subtotalJenisBiaya->selisih,
                        'achievement' => $subtotalJenisBiaya->achievement,
                        'realisasi_rp' => $subtotalJenisBiaya->realisasi_rp,
                        'anggaran_rp' => $subtotalJenisBiaya->anggaran_rp,
                        'selisih_rp' => $subtotalJenisBiaya->selisih_rp,
                    ],
                ]);

                $biayaData = [
                    'target_tahun' => $targetTahun,
                    'target_bulan' => $targetBulan,
                    'periode_label' => \Carbon\Carbon::create($targetTahun, $targetBulan, 1)->translatedFormat('F Y'),
                    'is_fallback' => !$hasData,
                    'kartu_langsung' => $subtotalJenisBiaya,
                    'sections' => [
                        [
                            'id' => 'sec_stasiun',
                            'kode' => 'stasiun',
                            'judul' => 'I. BIAYA STASIUN PKS',
                            'subjudul' => 'Rincian alokasi biaya operasional pabrik per stasiun olah',
                            'badge' => count($stasiunItems) . ' Stasiun',
                            'items' => $stasiunItems,
                            'subtotal' => $subtotalStasiun,
                        ],
                        [
                            'id' => 'sec_jenis_biaya',
                            'kode' => 'jenis_biaya',
                            'judul' => 'II. BIAYA LANGSUNG PKS (PER ELEMEN BIAYA)',
                            'subjudul' => 'Rincian biaya operasional langsung berdasarkan jenis pengeluaran',
                            'badge' => count($jenisBiayaItems) . ' Elemen Biaya',
                            'items' => $jenisBiayaItems,
                            'subtotal' => $subtotalJenisBiaya,
                        ],
                    ],
                    'rekapitulasi' => [
                        'id' => 'sec_rekap',
                        'judul' => 'III. REKAPITULASI TOTAL BIAYA PABRIK (PKS)',
                        'subjudul' => 'Kompilasi total biaya langsung operasional, biaya tidak langsung, dan grand total pabrik',
                        'rows' => $rekapRows,
                    ]
                ];

                // Also populate $rincians flat collection for backward compatibility
                $rincians = $stasiunItems->concat($jenisBiayaItems);
            } else {
                $rincians = collect();
                $biayaData = null;
            }
        } else {
            $upload = \App\Models\LphUpload::where('tanggal', $tanggalStr)->first();
            if ($upload) {
                if ($kode === 'tbs_proses') {
                    $barisTbs = \App\Models\LphBaris::where('upload_id', $upload->id)
                        ->where('seksi', 'I')
                        ->whereIn('baris_excel', array_merge([9], range(11, 48), [85]))
                        ->orderBy('baris_excel')
                        ->get();

                    if ($barisTbs->isNotEmpty()) {
                        $rincians = $barisTbs->map(function($b) {
                            return (object) [
                                'label' => $b->label,
                                'tingkat' => $b->tingkat,
                                'sd_hari_ini' => $b->sd_hari_ini !== null ? round($b->sd_hari_ini / 1000) : null,
                                'ang_bulan_ini' => $b->ang_bulan_ini !== null ? round($b->ang_bulan_ini / 1000) : null,
                                'realisasi' => $b->real_sd_bulan_ini !== null ? round($b->real_sd_bulan_ini / 1000) : null,
                                'anggaran' => $b->ang_sd_bulan_ini !== null ? round($b->ang_sd_bulan_ini / 1000) : null,
                                'ang_setahun' => $b->ang_setahun !== null ? round($b->ang_setahun / 1000) : null,
                            ];
                        });
                    } else {
                        $rincians = \App\Models\LphRincian::where('upload_id', $upload->id)
                            ->where('kode_indikator', $kode)->orderBy('urutan')->get();
                    }
                } elseif ($kode === 'kapasitas') {
                    $row48 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 48)->first();
                    $row261 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 261)->first();
                    $row260 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 260)->first();
                    $row262 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 262)->first();
                    $row266 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 266)->first();

                    if ($row48 || $row261) {
                        $rincians = collect([
                            (object) [
                                'label' => 'TBS Diolah',
                                'satuan' => 'Ton',
                                'realisasi' => $row48 && $row48->real_sd_bulan_ini !== null ? round($row48->real_sd_bulan_ini / 1000) : null,
                                'anggaran' => $row48 && $row48->ang_sd_bulan_ini !== null ? round($row48->ang_sd_bulan_ini / 1000) : null,
                                'keterangan' => 'Total bahan baku diproses'
                            ],
                            (object) [
                                'label' => 'Jam Olah',
                                'satuan' => 'Jam',
                                'realisasi' => $row261 && $row261->real_sd_bulan_ini !== null ? round((float)$row261->real_sd_bulan_ini, 2) : null,
                                'anggaran' => $row261 && $row261->ang_sd_bulan_ini !== null ? round((float)$row261->ang_sd_bulan_ini, 2) : null,
                                'keterangan' => 'Waktu operasi mesin press'
                            ],
                            (object) [
                                'label' => 'Jam Shift Kerja',
                                'satuan' => 'Jam',
                                'realisasi' => $row260 && $row260->real_sd_bulan_ini !== null ? round((float)$row260->real_sd_bulan_ini, 2) : null,
                                'anggaran' => null,
                                'keterangan' => 'Total jam shift tersedia'
                            ],
                            (object) [
                                'label' => 'Jam Tidak Produktif',
                                'satuan' => 'Jam',
                                'realisasi' => $row262 && $row262->real_sd_bulan_ini !== null ? round((float)$row262->real_sd_bulan_ini, 2) : null,
                                'anggaran' => null,
                                'keterangan' => 'Total henti / kendala proses'
                            ],
                            (object) [
                                'label' => 'Utilisasi Kapasitas',
                                'satuan' => '%',
                                'realisasi' => $row266 && $row266->real_sd_bulan_ini !== null ? round((float)$row266->real_sd_bulan_ini, 2) : null,
                                'anggaran' => ($row266 && $row266->ang_sd_bulan_ini !== null) ? round((float)$row266->ang_sd_bulan_ini, 2) : null,
                                'keterangan' => 'Pemanfaatan kapasitas terpasang'
                            ],
                        ]);
                    } else {
                        $rincians = \App\Models\LphRincian::where('upload_id', $upload->id)
                            ->where('kode_indikator', $kode)->orderBy('urutan')->get();
                    }
                } elseif ($kode === 'uf_commercial') {
                    $row48 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 48)->first();
                    $row265 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 265)->first();
                    $row8 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 8)->first();
                    $row267 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 267)->first();

                    if ($row48 || $row265) {
                        $rincians = collect([
                            (object) [
                                'label' => 'TBS Diolah',
                                'satuan' => 'Ton',
                                'realisasi' => $row48 && $row48->real_sd_bulan_ini !== null ? round($row48->real_sd_bulan_ini / 1000) : null,
                                'anggaran' => $row48 && $row48->ang_sd_bulan_ini !== null ? round($row48->ang_sd_bulan_ini / 1000) : null,
                                'keterangan' => 'Total TBS diproses'
                            ],
                            (object) [
                                'label' => 'Kapasitas Olah',
                                'satuan' => 'Ton/Jam',
                                'realisasi' => $row265 && $row265->real_sd_bulan_ini !== null ? round((float)$row265->real_sd_bulan_ini, 2) : null,
                                'anggaran' => $row265 && $row265->ang_sd_bulan_ini !== null ? round((float)$row265->ang_sd_bulan_ini, 2) : null,
                                'keterangan' => 'Throughput rata-rata pabrik'
                            ],
                            (object) [
                                'label' => 'Hari Olah Pabrik',
                                'satuan' => 'Hari',
                                'realisasi' => $row8 && $row8->real_sd_bulan_ini !== null ? (float)$row8->real_sd_bulan_ini : null,
                                'anggaran' => $row8 && $row8->ang_sd_bulan_ini !== null ? (float)$row8->ang_sd_bulan_ini : null,
                                'keterangan' => 'Hari operasi pabrik'
                            ],
                            (object) [
                                'label' => 'Utility Factor Capacity',
                                'satuan' => '%',
                                'realisasi' => $row267 && $row267->real_sd_bulan_ini !== null ? round((float)$row267->real_sd_bulan_ini, 2) : null,
                                'anggaran' => null,
                                'keterangan' => 'UF berbasis jam olah'
                            ],
                        ]);
                    } else {
                        $rincians = \App\Models\LphRincian::where('upload_id', $upload->id)
                            ->where('kode_indikator', $kode)->orderBy('urutan')->get();
                    }
                } else {
                    $rincians = \App\Models\LphRincian::where('upload_id', $upload->id)
                        ->where('kode_indikator', $kode)->orderBy('urutan')->get();
                }
            } else {
                $rincians = collect();
            }
        }

        // Khusus TBS Proses: siapkan data Alur TBS (Stock Awal, Diterima, Diolah, Stock Akhir)
        $alur = [
            'bulan_ini' => [
                'stock_awal' => 0,
                'diterima' => 0,
                'diolah' => 0,
                'stock_akhir' => 0,
            ],
            'sd_bulan_ini' => [
                'stock_awal' => 0,
                'diterima' => 0,
                'diolah' => 0,
                'stock_akhir' => 0,
            ],
        ];

        if ($kode === 'tbs_proses' && isset($upload) && $upload) {
            $row9 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 9)->first();
            $row44 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 44)->first();
            $row48 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 48)->first();
            $row85 = \App\Models\LphBaris::where('upload_id', $upload->id)->where('baris_excel', 85)->first();

            if ($row9 || $row44 || $row48 || $row85) {
                $alur['bulan_ini'] = [
                    'stock_awal' => $row9 && $row9->sd_hari_ini !== null ? round($row9->sd_hari_ini / 1000) : 0,
                    'diterima' => $row44 && $row44->sd_hari_ini !== null ? round($row44->sd_hari_ini / 1000) : 0,
                    'diolah' => $row48 && $row48->sd_hari_ini !== null ? round($row48->sd_hari_ini / 1000) : 0,
                    'stock_akhir' => $row85 && $row85->sd_hari_ini !== null ? round($row85->sd_hari_ini / 1000) : 0,
                ];
                $alur['sd_bulan_ini'] = [
                    'stock_awal' => $row9 && $row9->real_sd_bulan_ini !== null ? round($row9->real_sd_bulan_ini / 1000) : 0,
                    'diterima' => $row44 && $row44->real_sd_bulan_ini !== null ? round($row44->real_sd_bulan_ini / 1000) : 0,
                    'diolah' => $row48 && $row48->real_sd_bulan_ini !== null ? round($row48->real_sd_bulan_ini / 1000) : 0,
                    'stock_akhir' => $row85 && $row85->real_sd_bulan_ini !== null ? round($row85->real_sd_bulan_ini / 1000) : 0,
                ];
            }
        }

        // 3. Get Trends
        $trens = \App\Models\LphTren::where('tanggal', $tanggalStr)->where('kode', $kode)->get();
        $trenHarian = $trens->where('jenis', 'harian')->sortBy(function($t) { return (int)$t->periode; })->values();
        $trenBulanan = $trens->where('jenis', 'bulanan')->sortBy(function($t) { return (int)$t->periode; })->filter(function($t) {
            return $t->periode !== 12 && $t->periode !== '12';
        })->values();

        $bulanNama = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        $mapBulan = [
            'JAN' => 'Jan', 'FEB' => 'Feb', 'MAR' => 'Mar', 'APR' => 'Apr',
            'MAY' => 'Mei', 'JUN' => 'Jun', 'JUL' => 'Jul', 'AUG' => 'Agu',
            'SEP' => 'Sep', 'OCT' => 'Okt', 'NOV' => 'Nov', 'DEC' => 'Des'
        ];

        foreach ($trenBulanan as $t) {
            $p = $t->periode;
            if (is_numeric($p) && $p >= 1 && $p <= 11) {
                $t->periode = $bulanNama[(int)$p];
            } elseif (is_string($p) && isset($mapBulan[strtoupper($p)])) {
                $t->periode = $mapBulan[strtoupper($p)];
            }
        }

        return [
            'title' => "Detail " . $this->indicators[$kode]['label'] . " - " . $dashboardData['title'],
            'summary' => $summary,
            'rincians' => $rincians,
            'biaya_data' => $biayaData,
            'alur' => $alur,
            'tren_harian' => $trenHarian,
            'tren_bulanan' => $trenBulanan,
            'meta' => $this->indicators[$kode]
        ];
    }
}
