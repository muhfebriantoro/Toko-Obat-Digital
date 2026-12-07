<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Transaksi</title>
    <style>
       
        @page { margin: 40px 36px 55px 36px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #222; }

        h1 { font-size: 18px; margin: 0 0 3px 0; color: #20a4f3; }
        .sub { font-size: 10px; color: #666; margin: 0 0 2px 0; }
        .garis { border-top: 2px solid #20a4f3; margin: 10px 0 14px 0; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th {
            background: #20a4f3; color: #fff; text-align: left;
            padding: 7px 6px; font-size: 10px;
        }
        table.data td { padding: 6px; border-bottom: 1px solid #dde3e8; vertical-align: top; }
        table.data tr.genap td { background: #f4f7fa; }
        .tengah { text-align: center; }
        .kanan  { text-align: right; }
        .kosong { text-align: center; color: #777; padding: 18px; }

        table.ringkasan { margin-top: 16px; border-collapse: collapse; }
        table.ringkasan td { padding: 3px 12px 3px 0; font-size: 11px; }

        /* Footer berulang di tiap halaman */
        .footer { position: fixed; bottom: -32px; left: 0; right: 0; font-size: 8px; color: #999; }
        .footer .nomor { text-align: right; }
        .footer .nomor:before { content: "Halaman " counter(page); }

        tr { page-break-inside: avoid; }
    </style>
</head>
<body>
    <div class="footer">
        <table width="100%"><tr>
            <td>Tobatdig - Laporan Transaksi</td>
            <td class="nomor"></td>
        </tr></table>
    </div>

    <h1>Laporan Data Transaksi</h1>
    <p class="sub">Toko Obat Digital (Tobatdig)</p>
    <p class="sub">Dicetak: {{ $tanggalCetak->format('d/m/Y H:i') }} &nbsp;|&nbsp; Status: {{ $status ?? 'Semua' }}</p>
    <div class="garis"></div>

    <table class="data">
        <thead>
            <tr>
                <th class="tengah" width="6%">No</th>
                <th width="20%">ID Transaksi</th>
                <th width="28%">Nama Pembeli</th>
                <th class="kanan" width="18%">Total Harga</th>
                <th class="tengah" width="10%">Status</th>
                <th width="18%">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $t)
            <tr class="{{ $loop->even ? 'genap' : '' }}">
                <td class="tengah">{{ $loop->iteration }}</td>
                <td>{{ $t->kode_transaksi }}</td>
                <td>{{ $t->nama_pembeli }}</td>
                <td class="kanan">{{ $t->total_rupiah }}</td>
                <td class="tengah">{{ $t->status }}</td>
                <td>{{ $t->tanggal_transaksi->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="kosong">Tidak ada data transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ringkasan">
        <tr><td><strong>Jumlah transaksi</strong></td><td>: {{ $jumlah }}</td></tr>
        <tr><td><strong>Total keseluruhan</strong></td><td>: {{ \App\Models\Transaksi::rupiah($total) }}</td></tr>
    </table>
</body>
</html>
