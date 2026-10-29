<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class CatatanHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'catatan_harian';
    protected $guarded = [];
}
