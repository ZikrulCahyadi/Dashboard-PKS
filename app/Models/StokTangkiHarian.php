<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class StokTangkiHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'stok_tangki_harian';
    protected $guarded = [];

    public function tangki()
    {
        return $this->belongsTo(Tangki::class, 'tangki_id');
    }
}
