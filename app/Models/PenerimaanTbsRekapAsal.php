<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaanTbsRekapAsal extends Model
{
    protected $table = 'penerimaan_tbs_rekap_asals';
    protected $guarded = [];

    public function upload()
    {
        return $this->belongsTo(LphUpload::class, 'upload_id');
    }
}
