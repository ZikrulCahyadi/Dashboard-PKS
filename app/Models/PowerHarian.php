<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class PowerHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'power_harian';
    protected $guarded = [];
}
