<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RiwayatPerubahan extends Model {
    protected $table = 'riwayat_perubahan';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['kunci' => 'array', 'nilai_lama' => 'array', 'nilai_baru' => 'array'];
}
