<!DOCTYPE html>
<html>

<head>
    <title>Struk {{ $header->kode_pesanan }}</title>
    <style>
        /* Gaya struk thermal: font monospace, lebar 300px, margin otomatis tengah */
        body {
            font-family: monospace;
            width: 300px;
            margin: 20px auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 4px 0;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        hr {
            border: 1px dashed #000;
        }

        /* Saat dicetak, tombol kembali disembunyikan */
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<!-- Saat halaman terbuka otomatis membuka dialog cetak browser -->

<body onload="window.print()">
    <center>
        <h3>TIBAL GARDEN</h3>
        <p>Struk Pembayaran</p>
    </center>
    <hr>
    <!-- Info header transaksi dari tabel pesanans -->
    <p>Kode : {{ $header->kode_pesanan }}<br>
        Pelanggan : {{ $header->nama_pelanggan ?? '-' }}<br>
        Tgl : {{ $header->tanggal }}</p>
    <hr>
    <!-- Loop item menu yang dibeli dari tabel detail_pesanans -->
    <table>
        @foreach($detail as $d)
        <tr>
            <td colspan="2">{{ $d->nama_menu }} ({{ $d->catatan }})</td>
        </tr>
        <tr>
            <td>{{ $d->jumlah }} x {{ number_format($d->harga, 0, ',', '.') }}</td>
            <td class="text-right">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
    <hr>
    <!-- Ringkasan pembayaran: total, uang bayar, kembalian -->
    <table>
        <tr>
            <td>Total</td>
            <td class="text-right">Rp. {{ number_format($header->total_harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td class="text-right">Rp. {{ number_format($header->uang_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Kembali</td>
            <td class="text-right">Rp. {{ number_format($header->kembalian, 0, ',', '.') }}</td>
        </tr>
    </table>
    <hr>
    <center>
        <p>Terima Kasih!</p>
    </center>
    <!-- Tombol kembali hanya tampil di layar, tidak ikut tercetak -->
    <div style="text-align:center; margin-top:30px;" class="no-print">
        <a href="/">← Kembali</a>
    </div>
</body>

</html>