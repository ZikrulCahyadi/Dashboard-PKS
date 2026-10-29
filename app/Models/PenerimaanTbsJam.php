<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class PenerimaanTbsJam extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'penerimaan_tbs_jam';
    protected $guarded = [];
}
