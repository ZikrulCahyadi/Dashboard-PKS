<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaanTbsHarian extends Model
{
    protected $table = 'penerimaan_tbs_harians';
    protected $guarded = [];

    public function upload()
    {
        return $this->belongsTo(LphUpload::class, 'upload_id');
    }
}
