<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class KalenderHari extends Model {
    protected $table = 'kalender_hari';
    protected $primaryKey = 'tanggal';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
}
