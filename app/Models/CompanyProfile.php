<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Satu baris = satu bagian profil perusahaan
 * (Tentang Kami, Visi, Misi, Sejarah, Keunggulan, dst).
 */
class CompanyProfile extends Model
{
    public const CATEGORIES = [
        'Tentang Kami',
        'Visi',
        'Misi',
        'Sejarah',
        'Keunggulan',
        'Lainnya',
    ];

    protected $fillable = [
        'title', 'category', 'content', 'image', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }
}
