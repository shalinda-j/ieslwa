<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Newsletter extends Model
{
    protected $fillable = [
        'title',
        'description',
        'file_path',
        'file_size',
        'year',
        'month',
        'published_date',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_date' => 'date',
    ];

    public function getDownloadUrl(): string
    {
        if (! $this->file_path) {
            return '';
        }

        if (Str::startsWith($this->file_path, ['http://', 'https://'])) {
            return $this->file_path;
        }

        if (Str::startsWith($this->file_path, 'newsletters/')) {
            return Storage::disk('public')->exists($this->file_path)
                ? Storage::disk('public')->url($this->file_path)
                : '';
        }

        return file_exists(public_path($this->file_path)) ? asset($this->file_path) : '';
    }

    public function getViewerUrl(): string
    {
        $base = $this->getDownloadUrl();

        return $base === '' ? '' : $base.'#toolbar=0&navpanes=0&scrollbar=1&view=FitH';
    }

    public function getFileUrlAttribute(): string
    {
        return $this->getDownloadUrl();
    }

    public function getFileSizeFormatted(): string
    {
        $bytes = (int) ($this->file_size ?? 0);
        if ($bytes <= 0) {
            return '';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 1).' '.$units[$i];
    }

    public function getFileSizeFormattedAttribute(): string
    {
        return $this->getFileSizeFormatted();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderByDesc('year')->orderByDesc('published_date');
    }
}
