<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk / Layanan</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .kop { border-bottom: 3px solid #0f5132; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h1 { margin: 0; font-size: 18px; color: #0f5132; }
        .kop p { margin: 2px 0 0; color: #555; font-size: 10px; }
        h2 { font-size: 14px; margin: 0 0 4px; }
        .meta { color: #555; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0f5132; color: #fff; text-align: left; padding: 6px; font-size: 10.5px; }
        td { padding: 6px; border-bottom: 1px solid #ddd; vertical-align: top; }
        tr:nth-child(even) td { background: #f5f8f6; }
        .r { text-align: right; } .c { text-align: center; }
        .foot { margin-top: 22px; font-size: 10px; color: #555; }
        .sign { margin-top: 36px; width: 200px; float: right; text-align: center; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>{{ $site['site_name'] }}</h1>
        <p>{{ $site['address'] }} &bull; Telp. {{ $site['phone'] }} &bull; {{ $site['email'] }}</p>
    </div>

    <h2>LAPORAN DATA PRODUK / LAYANAN</h2>
    <div class="meta">
        Kategori: <strong>{{ $filters['category'] ?: 'Semua' }}</strong> &nbsp;|&nbsp;
        Status: <strong>{{ ['active' => 'Aktif', 'inactive' => 'Nonaktif'][$filters['status']] ?? 'Semua' }}</strong> &nbsp;|&nbsp;
        Dicetak: {{ now()->translatedFormat('d F Y H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th class="c" style="width:28px">No</th>
                <th>Nama</th>
                <th style="width:100px">Kategori</th>
                <th class="r" style="width:90px">Harga</th>
                <th class="c" style="width:55px">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $p)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $p->name }}</strong><br>
                        <span style="color:#666">{{ \Illuminate\Support\Str::limit($p->description, 110) }}</span>
                    </td>
                    <td>{{ $p->category }}</td>
                    <td class="r">{{ $p->price_formatted }}</td>
                    <td class="c">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="c">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="foot">Total data: <strong>{{ $products->count() }}</strong></div>

    <div class="sign">
        Jakarta, {{ now()->translatedFormat('d F Y') }}<br>Dicetak oleh,<br><br><br><br>
        <strong>{{ $printedBy ?? 'Administrator' }}</strong>
    </div>
</body>
</html>
