<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class ShiftHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'shift_harian';
    protected $guarded = [];
}
