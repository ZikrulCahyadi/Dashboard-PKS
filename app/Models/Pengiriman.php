<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    protected $table = 'pengirimans';
    protected $guarded = [];

    public function upload()
    {
        return $this->belongsTo(LphUpload::class, 'upload_id');
    }
}
