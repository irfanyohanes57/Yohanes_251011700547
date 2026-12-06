<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const CATEGORIES = [
        'Lapangan Futsal',
        'Lapangan Badminton',
        'Lapangan Basket',
        'Mini Soccer',
        'Fasilitas Pendukung',
        'Event & Turnamen',
    ];

    protected $fillable = [
        'name', 'category', 'description', 'price',
        'price_unit', 'image', 'is_active',
    ];

    protected $casts = [
        'price'     => 'integer',
        'is_active' => 'boolean',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }

    public function getPriceFormattedAttribute(): string
    {
        return $this->price > 0
            ? 'Rp '.number_format($this->price, 0, ',', '.').($this->price_unit ? ' / '.$this->price_unit : '')
            : 'Hubungi Kami';
    }
}
