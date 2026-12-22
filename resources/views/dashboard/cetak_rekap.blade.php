<!DOCTYPE html>
<html>

<head>
    <title>Rekapitulasi Harian - Tibal Garden</title>
    <style>
        /* Gaya cetak laporan: tabel rapi, tombol kembali disembunyikan saat print */
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #000;
            margin: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
        }

        .header p {
            margin: 4px 0 0;
            font-size: 12px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 6px 8px;
        }

        th {
            background: #eee;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .section-title {
            font-weight: bold;
            margin: 15px 0 8px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<!-- Halaman langsung memunculkan dialog cetak saat dibuka -->

<body onload="window.print()">

    <div class="header">
        <h2>TIBAL GARDEN CAFÉ</h2>
        <p>Sistem Informasi Point of Sale (POS) — Laporan Penjualan & Closing Harian</p>
    </div>

    <!-- Header laporan: periode sesuai filter tanggal, nama pencetak, jumlah transaksi -->
    <table>
        <tr>
            <td width="20%"><strong>Periode Tanggal</strong></td>
            <td width="30%">{{ date('d F Y', strtotime($tanggal)) }}</td>
            <td width="20%"><strong>Dicetak Oleh</strong></td>
            <td width="30%">{{ session('nama') ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Jumlah Transaksi</strong></td>
            <td>{{ $jumlahTransaksi }} Transaksi</td>
            <td><strong>Waktu Cetak</strong></td>
            <td>{{ date('d-m-Y H:i') }}</td>
        </tr>
    </table>

    <div class="section-title">A. RINGKASAN REKAPITULASI PENDAPATAN &amp; CLOSING LACI</div>
    <!-- Ringkasan: pendapatan tunai, keep change terpisah, target laci, uang fisik, selisih -->
    <table>
        <tr>
            <td>Pendapatan Penjualan</td>
            <td class="text-right">Rp. {{ number_format($totalOmset, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Pendapatan Lain-Lain (Keep Change)</td>
            <td class="text-right">Rp. {{ number_format($totalKeepChange, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Target Uang di Laci Kasir (Tanpa Keep Change)</strong></td>
            <td class="text-right"><strong>Rp. {{ number_format($targetFisik, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Uang di Laci Kasir</td>
            <td class="text-right">Rp. {{ number_format($uangFisik, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Selisih Laci Kasir</td>
            <td class="text-right">Rp. {{ number_format(abs($selisih), 0, ',', '.') }}
                ({{ $selisih == 0 ? 'Cocok' : ($selisih > 0 ? 'Lebih' : 'Kurang') }})
            </td>
        </tr>
    </table>

    <div class="section-title">B. RINCIAN TRANSAKSI PENJUALAN ({{ date('d F Y', strtotime($tanggal)) }})</div>
    <!-- Rincian transaksi hanya untuk tanggal yang dipilih -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>Kode Pesanan</th>
                <th>Pelanggan</th>
                <th>Metode</th>
                <th>Keep Change</th>
                <th>Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $t)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ date('H:i', strtotime($t->created_at)) }}</td>
                <td>{{ $t->kode_pesanan }}</td>
                <td>{{ $t->nama_pelanggan ?? '-' }}</td>
                <td>Tunai</td>
                <td class="text-right">Rp. {{ number_format($t->keep_change ?? 0, 0, ',', '.') }}</td>
                <td class="text-right">Rp. {{ number_format($t->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;">Tidak ada transaksi pada tanggal ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tombol kembali hanya tampil di layar, tidak ikut tercetak -->
    <div style="text-align:center; margin-top:30px;" class="no-print">
        <a href="/">← Kembali</a>
    </div>

</body>

</html>