<?php
return [
    'sheet_name' => 'LPH',
    'date_cells' => [
        'hari' => 'L3',
        'bulan' => 'M4',
        'tahun' => 'N3'
    ],
    'indicators' => [
        'tbs_proses' => ['row' => 82, 'col_real' => 'L', 'col_ang' => 'M', 'type' => 'ton_bulat'],
        'kapasitas' => ['row' => 265, 'col_real' => 'L', 'col_ang' => 'M', 'type' => 'decimal_2'],
        'uf_commercial' => ['row' => 268, 'col_real' => 'L', 'col_ang' => 'M', 'type' => 'decimal_2'],
        'oer' => ['row' => 124, 'col_real' => 'L', 'col_ang' => 'M', 'type' => 'decimal_2'],
        'ker' => ['row' => 200, 'col_real' => 'L', 'col_ang' => 'M', 'type' => 'decimal_2'],
        'alb' => ['row' => 159, 'col_real' => 'L', 'col_ang' => 'M', 'type' => 'decimal_2'],
        'oil_losses' => ['row' => 289, 'col_real' => 'N', 'col_ang' => 'K', 'type' => 'decimal_3'],
        'kernel_losses' => ['row' => 302, 'col_real' => 'N', 'col_ang' => 'K', 'type' => 'decimal_3'],
    ]
];
