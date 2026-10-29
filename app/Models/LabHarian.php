<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class LabHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'lab_harian';
    protected $guarded = [];
}
