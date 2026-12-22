<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        // Tampilkan halaman form buat pesanan untuk kasir.
        return view('dashboard.pesanan');
    }

    public function cariMenu(Request $request)
    {
        // Ambil kata kunci pencarian dari autocomplete.
        $search = $request->search;

        // Jika kosong ambil 10 menu, jika ada isinya cari yang namanya mirip maksimal 5.
        if ($search == "") {
            $menu = DB::table('menus')->limit(10)->get();
        } else {
            $menu = DB::table('menus')->where('nama', 'like', '%' . $search . '%')->limit(5)->get();
        }

        // Susun hasil ke format JSON yang dibutuhkan jQuery UI autocomplete.
        $response = array();
        foreach ($menu as $m) {
            $response[] = array(
                "value" => $m->kode_product,
                "label" => $m->nama,
                "harga" => $m->harga,
                "kategori" => $m->kategori
            );
        }
        return response()->json($response);
    }

    public function store(Request $request)
    {
        // Validasi: nama pelanggan wajib, keranjang menu wajib ada, uang bayar harus angka.
        $request->validate([
            'nama_pelanggan' => 'required',
            'kode_product'   => 'required|array',
            'uang_bayar'     => 'required|integer'
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi!',
        ]);

        // Buat kode pesanan otomatis: INV-YYYYMMDD-urutan transaksi hari ini.
        $tanggal = date('Ymd');
        $urutan = DB::table('pesanans')->whereDate('tanggal', date('Y-m-d'))->count() + 1;
        $kode_pesanan = 'INV-' . $tanggal . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);

        // Hitung kembalian di backend dan ambil keep_change (default 0).
        $total = $request->total_harga;
        $bayar = $request->uang_bayar;
        $kembalian = $bayar - $total;
        $keep_change = $request->keep_change ?? 0;

        // Insert data utama transaksi ke tabel pesanans lalu simpan ID barunya.
        $pesanan_id = DB::table('pesanans')->insertGetId([
            'kode_pesanan'   => $kode_pesanan,
            'nama_pelanggan' => $request->nama_pelanggan,
            'tanggal'        => date('Y-m-d'),
            'total_harga'    => $total,
            'uang_bayar'     => $bayar,
            'kembalian'      => $kembalian,
            'keep_change'    => $keep_change,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // Loop semua item di keranjang lalu insert satu per satu ke detail_pesanans.
        foreach ($request->kode_product as $index => $kode) {
            DB::table('detail_pesanans')->insert([
                'pesanan_id'   => $pesanan_id,
                'kode_product' => $kode,
                'nama_menu'    => $request->nama_menu[$index],
                'harga'        => $request->harga[$index],
                'jumlah'       => $request->jumlah[$index],
                'subtotal'     => $request->subtotal[$index],
                'catatan'      => $request->catatan[$index] ?? '-',
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        // Kirim respon sukses beserta ID pesanan untuk ditangani AJAX.
        return response()->json([
            'success' => 'Transaksi berhasil disimpan!',
            'pesanan_id' => $pesanan_id
        ]);
    }

    public function history(Request $request)
    {
        // Ambil filter tanggal jika ada.
        $tanggal = $request->tanggal;

        // Query transaksi urut terbaru; jika tanggal dipilih, filter berdasarkan tanggal itu.
        $query = DB::table('pesanans')->orderBy('id', 'desc');
        if ($tanggal) {
            $query->where('tanggal', $tanggal);
        }
        $pesanan = $query->get();

        return view('dashboard.history', [
            'pesanan' => $pesanan,
            'tanggal' => $tanggal
        ]);
    }

    // Method yang tadi hilang: dipakai tombol Detail untuk mengambil data modal via AJAX.
    public function detailHistory($id)
    {
        // Ambil detail item menu berdasarkan pesanan_id.
        $detail = DB::table('detail_pesanans')->where('pesanan_id', $id)->get();

        // Ambil header transaksi (kode, pelanggan, tanggal) berdasarkan id pesanan.
        $header = DB::table('pesanans')->where('id', $id)->first();

        return response()->json([
            'header' => $header,
            'detail' => $detail
        ]);
    }

    public function cetakStruk($id)
    {
        // Ambil header dan detail transaksi untuk ditampilkan di halaman struk cetak.
        $header = DB::table('pesanans')->where('id', $id)->first();
        $detail = DB::table('detail_pesanans')->where('pesanan_id', $id)->get();

        return view('dashboard.struk', [
            'header' => $header,
            'detail' => $detail
        ]);
    }
}