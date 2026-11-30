<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebLogo extends Model
{
    protected $fillable = [
        'judul',
        'file_path',
        'is_active',
        'is_default',
        'file_size',
        'image_data',
        'mime_type',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    public function getUrlAttribute(): string
    {
        if ($this->is_default || $this->file_path === 'images/fr-logo.png') {
            return asset('images/fr-logo.png');
        }

        if (str_starts_with($this->file_path, 'http://') || str_starts_with($this->file_path, 'https://')) {
            return $this->file_path;
        }

        if (!empty($this->image_data)) {
            return route('web.logo.show', $this->id);
        }

        if (file_exists(public_path($this->file_path))) {
            return asset($this->file_path);
        }

        return route('web.logo.show', $this->id);
    }

    public function getFormattedSizeAttribute(): string
    {
        if (!$this->file_size) return '-';
        if ($this->file_size >= 1048576) {
            return number_format($this->file_size / 1048576, 2) . ' MB';
        }
        return number_format($this->file_size / 1024, 1) . ' KB';
    }
}
