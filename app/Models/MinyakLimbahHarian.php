<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class MinyakLimbahHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'minyak_limbah_harian';
    protected $guarded = [];
}
