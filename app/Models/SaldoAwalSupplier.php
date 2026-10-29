<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecordsRiwayatPerubahan;

class SaldoAwalSupplier extends Model
{
    use RecordsRiwayatPerubahan;

    protected $table = 'saldo_awal_suppliers';
    protected $guarded = [];
}
