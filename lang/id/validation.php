<?php

return [

    'accepted' => ':attribute harus diterima.',
    'array' => ':attribute harus berupa array.',
    'boolean' => ':attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => ':attribute bukan tanggal yang valid.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'exists' => ':attribute yang dipilih tidak valid.',
    'file' => ':attribute harus berupa file.',
    'image' => ':attribute harus berupa gambar (jpg, jpeg, png, webp).',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'mimes' => ':attribute harus berupa file bertipe: :values.',
    'numeric' => ':attribute harus berupa angka.',
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah digunakan.',
    'uploaded' => ':attribute gagal diunggah (ukuran file mungkin terlalu besar).',
    'url' => 'Format :attribute harus berupa URL yang valid (diawali http:// atau https://).',

    'between' => [
        'numeric' => ':attribute harus di antara :min dan :max.',
        'file' => 'Ukuran :attribute harus di antara :min dan :max kilobyte.',
        'string' => ':attribute harus di antara :min dan :max karakter.',
    ],
    'max' => [
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'file' => 'Ukuran :attribute tidak boleh lebih dari :max kilobyte.',
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
        'array' => ':attribute tidak boleh memiliki lebih dari :max item.',
    ],
    'min' => [
        'numeric' => ':attribute minimal bernilai :min.',
        'file' => 'Ukuran :attribute minimal :min kilobyte.',
        'string' => ':attribute minimal :min karakter.',
        'array' => ':attribute minimal memiliki :min item.',
    ],

    'custom' => [],

    'attributes' => [
        'email' => 'Email',
        'password' => 'Password',

        'title' => 'Judul',
        'excerpt' => 'Ringkasan',
        'content' => 'Isi',
        'image' => 'Gambar',
        'status' => 'Status',

        'name' => 'Nama',
        'category' => 'Kategori',
        'description' => 'Deskripsi',
        'price' => 'Harga',
        'price_unit' => 'Satuan harga',
        'is_active' => 'Status aktif',

        'caption' => 'Keterangan',
        'sort_order' => 'Urutan',

        'site_name' => 'Nama website',
        'tagline' => 'Tagline',
        'address' => 'Alamat',
        'phone' => 'Telepon',
        'whatsapp' => 'WhatsApp',
        'opening_hours' => 'Jam operasional',
        'instagram' => 'Instagram',
        'maps_url' => 'Link Google Maps',
    ],

];
