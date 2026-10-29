<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class PowerParalelHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'power_paralel_harian';
    protected $guarded = [];
}
