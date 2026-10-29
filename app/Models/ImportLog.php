<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportLog extends Model
{
    protected $guarded = [];

    protected $fillable = ['user_id', 'file_name', 'tahun', 'bulan', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

