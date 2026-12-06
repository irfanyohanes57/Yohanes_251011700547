<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pengaturan website (identitas & kontak) dalam bentuk key => value.
 */
class Setting extends Model
{
    public $timestamps = false;

    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'site_name'     => 'Pandu Jaya Permai Sport Center',
        'tagline'       => 'Tempat olahraga nyaman untuk semua kalangan',
        'address'       => 'Jl. Contoh No. 1, Jakarta',
        'phone'         => '021-0000-0000',
        'whatsapp'      => '6281200000000',
        'email'         => 'info@pandujayapermai.com',
        'opening_hours' => 'Setiap hari, 08.00 - 23.00 WIB',
        'instagram'     => '',
        'maps_url'      => '',
    ];

    /** Semua pengaturan (nilai default ditimpa nilai dari database). */
    public static function allWithDefaults(): array
    {
        return array_merge(self::DEFAULTS, static::pluck('value', 'key')->toArray());
    }
}
