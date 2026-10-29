<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class ByProductHarian extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'by_product_harian';
    protected $guarded = [];
}
