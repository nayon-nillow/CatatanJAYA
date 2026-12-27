<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AirMinumanController extends Controller
{
    // Daftar varian dan harga satuan sesuai sketsa.
    private $varianHarga = [
        'Galon Aqua'      => 22000,
        'Galon Super O²'  => 16000,
        'Botol Super O²'  => 16500,
    ];

    // Dashboard air minuman: tampilkan 3 tombol utama.
    public function index()
    {
        return view('air_minuman.dashboard');
    }

    // Halaman form Buat List.
    public function buat()
    {
        return view('air_minuman.buat', [
            'varianHarga' => $this->varianHarga,
        ]);
    }

    // Simpan data list baru ke database.
    public function simpan(Request $request)
    {
        // Pesan error validasi.
        $message = [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi!',
            'varian_barang.required'  => 'Varian barang wajib dipilih!',
            'jumlah_beli.required'    => 'Jumlah beli wajib diisi!',
            'jumlah_beli.integer'     => 'Jumlah beli harus angka!',
            'jumlah_beli.min'         => 'Jumlah beli minimal 1!',
            'status.required'         => 'Pilih status sudah atau belum dibayar!',
            'status.in'               => 'Status tidak valid!',
        ];

        $validator = Validator::make($request->all(), [
            'nama_pelanggan' => 'required',
            'varian_barang'  => 'required|in:Galon Aqua,Galon Super O²,Botol Super O²',
            'jumlah_beli'    => 'required|integer|min:1',
            'status'         => 'required|in:sudah,belum',
        ], $message);

        if ($validator->passes()) {
            // Ambil harga satuan sesuai varian yang dipilih.
            $hargaSatuan = $this->varianHarga[$request->varian_barang];
            $totalHarga  = $hargaSatuan * (int) $request->jumlah_beli;
            $tanggalList = date('Y-m-d');
            $tanggalBayar = ($request->status === 'sudah') ? date('Y-m-d') : null;

            // Insert data list baru.
            DB::table('air_minumans')->insert([
                'nama_pelanggan' => $request->nama_pelanggan,
                'varian_barang'  => $request->varian_barang,
                'harga_satuan'   => $hargaSatuan,
                'jumlah_beli'    => (int) $request->jumlah_beli,
                'total_harga'    => $totalHarga,
                'status'         => $request->status,
                'tanggal_list'   => $tanggalList,
                'tanggal_bayar'  => $tanggalBayar,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            return response()->json(['success' => 'Data berhasil ditambahkan ke list!']);
        } else {
            return response()->json(['error' => $validator->errors()->all()], 422);
        }
    }

    // Halaman List Belum Bayar.
    public function belum()
    {
        $data = DB::table('air_minumans')
            ->where('status', 'belum')
            ->orderBy('id', 'desc')
            ->get();

        return view('air_minuman.belum', ['data' => $data]);
    }

    // Halaman List Sudah Bayar.
    public function sudah()
    {
        $data = DB::table('air_minumans')
            ->where('status', 'sudah')
            ->orderBy('id', 'desc')
            ->get();

        return view('air_minuman.sudah', ['data' => $data]);
    }

    // Ubah status pembayaran (dipakai tombol konfirmasi di card).
    public function ubahStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:sudah,belum',
        ]);

        // Siapkan data yang akan diupdate.
        $update = [
            'status'     => $request->status,
            'updated_at' => now(),
        ];

        // Jika jadi sudah bayar, isi tanggal_bayar; jika balik belum, kosongkan.
        if ($request->status === 'sudah') {
            $update['tanggal_bayar'] = date('Y-m-d');
        } else {
            $update['tanggal_bayar'] = null;
        }

        DB::table('air_minumans')->where('id', $id)->update($update);

        return response()->json(['success' => 'Status berhasil diubah!']);
    }

    // Hapus semua data berstatus belum bayar.
    public function bersihkanBelum()
    {
        DB::table('air_minumans')->where('status', 'belum')->delete();
        return response()->json(['success' => 'List belum bayar berhasil dibersihkan!']);
    }

    // Hapus semua data berstatus sudah bayar.
    public function bersihkanSudah()
    {
        DB::table('air_minumans')->where('status', 'sudah')->delete();
        return response()->json(['success' => 'List sudah bayar berhasil dibersihkan!']);
    }
}
