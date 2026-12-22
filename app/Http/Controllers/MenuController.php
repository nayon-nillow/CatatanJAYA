<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    public function index()
    {
        // Ambil semua data menu untuk ditampilkan di tabel halaman Data Menu.
        $menu = DB::table('menus')->get();
        return view('dashboard.menu', ['menu' => $menu]);
    }

    public function store(Request $request)
    {
        // Pesan error validasi dalam Bahasa Indonesia.
        $message = [
            'kode_product.required' => 'Kode Product wajib diisi!',
            'kode_product.unique'   => 'Kode Product sudah ada!',
            'nama.required'         => 'Nama Menu wajib diisi!',
            'nama.unique'           => 'Nama Menu sudah ada!',
            'harga.required'        => 'Harga wajib diisi!',
            'harga.integer'         => 'Harga harus berupa angka!',
            'kategori.required'     => 'Kategori wajib dipilih!',
            'kategori.in'           => 'Kategori tidak valid! Pilih Makanan, Minuman, atau Snack.'
        ];

        // Validasi tambah menu: kode & nama unik, harga angka, kategori hanya 3 pilihan.
        $validator = Validator::make($request->all(), [
            'kode_product' => 'required|unique:menus',
            'nama'         => 'required|unique:menus',
            'harga'        => 'required|integer',
            'kategori'     => 'required|in:makanan,minuman,snack',
        ], $message);

        // Jika valid, insert data menu baru ke database.
        if ($validator->passes()) {
            DB::table('menus')->insert([
                'kode_product' => $request->kode_product,
                'nama'         => $request->nama,
                'harga'        => $request->harga,
                'kategori'     => $request->kategori,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
            return response()->json(['success' => 'Menu berhasil ditambahkan!']);
        } else {
            // Jika gagal validasi, kirim daftar error ke AJAX.
            return response()->json(['error' => $validator->errors()->all()], 422);
        }
    }

    public function edit($id)
    {
        // Ambil satu data menu berdasarkan id lalu kirim sebagai JSON untuk isi modal edit.
        $menu = DB::table('menus')->where('id', $id)->first();
        return response()->json(['data' => $menu]);
    }

    public function update(Request $request)
    {
        // Ambil id lalu cari data lama di database.
        $id = $request->id;
        $existing = DB::table('menus')->where('id', $id)->first();

        // Jika data lama tidak ada, kembalikan error 404.
        if (!$existing) {
            return response()->json(['error' => ['Menu tidak ditemukan!']], 404);
        }

        // Pesan error validasi saat edit.
        $message = [
            'nama.required'     => 'Nama Menu wajib diisi!',
            'nama.unique'       => 'Nama Menu sudah ada!',
            'harga.required'    => 'Harga wajib diisi!',
            'harga.integer'     => 'Harga harus berupa angka!',
            'kategori.required' => 'Kategori wajib dipilih!',
            'kategori.in'       => 'Kategori tidak valid! Pilih Makanan, Minuman, atau Snack.'
        ];

        // Validasi edit: nama unik kecuali id sendiri, harga angka, kategori 3 pilihan.
        $validator = Validator::make($request->all(), [
            'nama'     => 'required|unique:menus,nama,' . $id,
            'harga'    => 'required|integer',
            'kategori' => 'required|in:makanan,minuman,snack',
        ], $message);

        // Jika valid, update data; kode_product dipaksa tetap memakai nilai lama.
        if ($validator->passes()) {
            DB::table('menus')->where('id', $id)->update([
                'kode_product' => $existing->kode_product,
                'nama'         => $request->nama,
                'harga'        => $request->harga,
                'kategori'     => $request->kategori,
                'updated_at'   => now(),
            ]);
            return response()->json(['success' => 'Menu berhasil diperbarui!']);
        } else {
            // Jika gagal validasi, kirim daftar error ke AJAX.
            return response()->json(['error' => $validator->errors()->all()], 422);
        }
    }

    public function destroy($id)
    {
        // Hapus menu berdasarkan id lalu kirim respon sukses.
        DB::table('menus')->where('id', $id)->delete();
        return response()->json(['success' => 'Menu berhasil dihapus!']);
    }
}
