<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KpiPeriode extends Model
{
    use HasFactory; protected $guarded = [];

    protected $fillable = [
        'tipe',
        'tahun',
        'bulan',
        'tbs_kg',
        'cpo_kg',
        'pk_kg',
        'jam_olah',
        'jam_komersial',
        'total_biaya_rp',
        'kapasitas',
        'biaya',
        'uf_commercial',
        'oer',
        'ker',
        'alb',
        'oil_losses',
        'kernel_losses',
        'keterangan'
    ];
}

