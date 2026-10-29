<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class PenerimaanTbs extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'penerimaan_tbs';
    protected $guarded = [];
}
