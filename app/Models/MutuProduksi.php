<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutuProduksi extends Model
{
    protected $table = 'mutu_produksis';
    protected $guarded = [];

    public function upload()
    {
        return $this->belongsTo(LphUpload::class, 'upload_id');
    }
}
