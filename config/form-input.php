<?php
return [
    'modul' => [
        'tbs' => [
            'judul' => 'Penerimaan TBS',
            'tipe' => 'grid_supplier',
            'model' => \App\Models\PenerimaanTbs::class,
        ],
        'shift' => [
            'judul' => 'Shift Harian',
            'tipe' => 'grid',
            'model' => \App\Models\ShiftHarian::class,
        ],
        'lab' => [
            'judul' => 'Lab Harian',
            'tipe' => 'grid',
            'model' => \App\Models\LabHarian::class,
        ],
        'stok-tangki' => [
            'judul' => 'Stok Tangki',
            'tipe' => 'grid',
            'model' => \App\Models\StokTangkiHarian::class,
        ],
        'stok-silo' => [
            'judul' => 'Stok Silo',
            'tipe' => 'grid',
            'model' => \App\Models\StokSiloHarian::class,
        ],
        'pengiriman' => [
            'judul' => 'Pengiriman',
            'tipe' => 'daftar',
            'model' => \App\Models\Pengiriman::class,
        ],
        'mutu-tbs' => [
            'judul' => 'Mutu TBS',
            'tipe' => 'grid',
            'model' => \App\Models\MutuTbsHarian::class,
        ],
        'by-product' => [
            'judul' => 'By-product',
            'tipe' => 'grid',
            'model' => \App\Models\ByProductHarian::class,
        ],
        'power' => [
            'judul' => 'Power',
            'tipe' => 'grid',
            'model' => \App\Models\PowerHarian::class,
        ],
        'minyak-limbah' => [
            'judul' => 'Minyak Limbah',
            'tipe' => 'grid',
            'model' => \App\Models\MinyakLimbahHarian::class,
        ],
    ]
];
