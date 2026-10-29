<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class ShiftPress extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'shift_press';
    protected $guarded = [];
}
