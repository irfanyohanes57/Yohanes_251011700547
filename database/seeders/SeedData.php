<?php

namespace Database\Seeders;

/**
 * Data contoh. Dipakai oleh DatabaseSeeder dan juga untuk membuat file .sql.
 * Silakan ubah isinya sesuai kondisi sebenarnya Pandu Jaya Permai Sport Center
 * (atau ubah langsung lewat halaman admin setelah aplikasi berjalan).
 */
class SeedData
{
    public const ADMIN_NAME = 'Administrator';
    public const ADMIN_EMAIL = 'admin@pandujaya.com';
    public const ADMIN_PASSWORD = 'admin12345';

    public static function settings(): array
    {
        return [
            'site_name'     => 'Pandu Jaya Permai Sport Center',
            'tagline'       => 'Tempat olahraga nyaman untuk keluarga, komunitas, dan sekolah',
            'address'       => 'Jl. Pandu Raya No. 10, Jakarta (ubah alamat sesuai lokasi sebenarnya)',
            'phone'         => '021-5555-0100',
            'whatsapp'      => '6281234567890',
            'email'         => 'info@pandujayapermai.com',
            'opening_hours' => 'Setiap hari, 08.00 - 23.00 WIB',
            'instagram'     => 'pandujayapermai',
            'maps_url'      => '',
        ];
    }

    public static function profiles(): array
    {
        return [
            ['Tentang Pandu Jaya Permai', 'Tentang Kami', 'Pandu Jaya Permai Sport Center adalah pusat olahraga yang menyediakan lapangan dan fasilitas berkualitas untuk futsal, badminton, basket, dan mini soccer. Kami melayani penyewaan harian, bulanan, hingga penyelenggaraan turnamen untuk komunitas, perusahaan, dan sekolah.', 1],
            ['Visi', 'Visi', 'Menjadi sport center pilihan utama yang mendorong gaya hidup sehat, sportif, dan penuh kebersamaan bagi masyarakat.', 2],
            ['Misi', 'Misi', "1. Menyediakan lapangan dan fasilitas olahraga yang bersih, aman, dan terawat.\n2. Memberikan pelayanan reservasi yang mudah dan ramah.\n3. Mendukung pembinaan atlet muda dan komunitas olahraga lokal.\n4. Menyelenggarakan event dan turnamen yang kompetitif dan menyenangkan.", 3],
            ['Sejarah Singkat', 'Sejarah', 'Berawal dari satu lapangan futsal sederhana, Pandu Jaya Permai terus berkembang menambah lapangan badminton, basket, dan area pendukung seperti kantin dan ruang ganti, seiring tingginya minat masyarakat terhadap olahraga.', 4],
            ['Kenapa Memilih Kami', 'Keunggulan', 'Lapangan berstandar baik, pencahayaan terang, harga bersahabat, lokasi mudah dijangkau, dan staf yang siap membantu Anda setiap hari.', 5],
        ];
    }

    public static function products(): array
    {
        // [name, category, description, price, price_unit]
        return [
            ['Lapangan Futsal Indoor', 'Lapangan Futsal', 'Lapangan futsal indoor dengan lantai vinyl berkualitas, pencahayaan LED, dan jaring pengaman. Cocok untuk latihan rutin maupun pertandingan persahabatan.', 150000, 'jam'],
            ['Lapangan Futsal Sintetis', 'Lapangan Futsal', 'Lapangan futsal rumput sintetis dengan permukaan empuk dan aman bagi pemain. Tersedia paket sewa bulanan untuk komunitas.', 130000, 'jam'],
            ['Lapangan Badminton', 'Lapangan Badminton', 'Lapangan badminton berlantai karpet standar dengan pencahayaan merata dan ventilasi baik. Bisa sewa per jam atau per bulan.', 50000, 'jam'],
            ['Lapangan Basket', 'Lapangan Basket', 'Lapangan basket ukuran standar dengan ring kokoh dan lantai anti-selip untuk latihan maupun pertandingan.', 120000, 'jam'],
            ['Mini Soccer', 'Mini Soccer', 'Lapangan mini soccer outdoor dengan rumput sintetis dan lampu sorot untuk permainan malam hari.', 250000, 'jam'],
            ['Kantin & Ruang Ganti', 'Fasilitas Pendukung', 'Kantin dengan makanan dan minuman segar, ruang ganti, kamar mandi bersih, dan area parkir luas bagi pengunjung.', 0, null],
            ['Paket Turnamen & Event', 'Event & Turnamen', 'Layanan penyelenggaraan turnamen, gathering perusahaan, dan acara sekolah lengkap dengan panitia, wasit, dan perlengkapan.', 0, null],
        ];
    }

    public static function articles(): array
    {
        // [title, slug, excerpt, content, status]
        return [
            [
                'Tips Memilih Lapangan Futsal yang Nyaman',
                'tips-memilih-lapangan-futsal-yang-nyaman',
                'Lantai, pencahayaan, dan sirkulasi udara menentukan kenyamanan bermain. Berikut hal yang perlu diperhatikan.',
                "Memilih lapangan futsal bukan hanya soal harga. Perhatikan jenis lantai agar tidak licin dan aman bagi sendi, pastikan pencahayaan merata, serta cek sirkulasi udara supaya permainan tetap nyaman.\n\nSelain itu, pilih tempat yang memiliki fasilitas pendukung seperti ruang ganti, toilet bersih, dan parkir luas. Di Pandu Jaya Permai, semua fasilitas tersebut tersedia untuk Anda.",
                'published',
            ],
            [
                'Manfaat Rutin Berolahraga Bersama Komunitas',
                'manfaat-rutin-berolahraga-bersama-komunitas',
                'Olahraga bersama komunitas membuat kita lebih disiplin, semangat, dan punya banyak teman baru.',
                "Berolahraga bersama komunitas terbukti membantu menjaga konsistensi. Ada rasa tanggung jawab untuk hadir, ada teman untuk saling menyemangati, dan suasana yang lebih menyenangkan.\n\nKomunitas futsal, badminton, maupun basket dapat memanfaatkan paket sewa bulanan kami dengan harga lebih hemat.",
                'published',
            ],
            [
                'Jadwal dan Cara Reservasi Lapangan',
                'jadwal-dan-cara-reservasi-lapangan',
                'Reservasi lapangan mudah: hubungi admin via WhatsApp, pilih jam, lalu lakukan konfirmasi.',
                "Untuk memesan lapangan, hubungi admin melalui WhatsApp atau telepon, sebutkan jenis lapangan, tanggal, dan jam yang diinginkan. Setelah jadwal tersedia, lakukan konfirmasi pembayaran agar jadwal Anda terkunci.\n\nJam operasional kami setiap hari mulai pukul 08.00 hingga 23.00 WIB.",
                'draft',
            ],
        ];
    }

    public static function galleries(): array
    {
        // Galeri dikosongkan; unggah foto lewat admin. (image wajib diisi)
        return [];
    }
}
