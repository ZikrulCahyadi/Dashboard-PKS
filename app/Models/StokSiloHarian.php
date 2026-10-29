<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class StokSiloHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'stok_silo_harian';
    protected $guarded = [];

    public function silo()
    {
        return $this->belongsTo(Silo::class, 'silo_id');
    }
}
