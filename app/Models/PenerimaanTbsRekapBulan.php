<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaanTbsRekapBulan extends Model
{
    protected $table = 'penerimaan_tbs_rekap_bulans';
    protected $guarded = [];

    public function upload()
    {
        return $this->belongsTo(LphUpload::class, 'upload_id');
    }
}
