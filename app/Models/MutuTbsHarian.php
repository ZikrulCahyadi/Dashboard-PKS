<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class MutuTbsHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'mutu_tbs_harian';
    protected $guarded = [];
}
