<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua user untuk ditampilkan di halaman Kelola User.
        $users = DB::table('users')->orderBy('id', 'asc')->get();
        return view('dashboard.user', ['users' => $users]);
    }

    public function store(Request $request)
    {
        // Pesan error validasi tambah user.
        $message = [
            'username.required' => 'Username wajib diisi!',
            'username.unique'   => 'Username sudah ada!',
            'nama.required'     => 'Nama wajib diisi!',
            'password.required' => 'Password wajib diisi!',
            'role.required'     => 'Role wajib dipilih!',
            'role.in'           => 'Role harus admin atau kasir!',
        ];

        // Validasi: username unik, nama & password wajib, role hanya admin/kasir.
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:users',
            'nama'     => 'required',
            'password' => 'required',
            'role'     => 'required|in:admin,kasir',
        ], $message);

        // Jika valid, insert user baru ke tabel users.
        if ($validator->passes()) {
            DB::table('users')->insert([
                'username' => $request->username,
                'password' => $request->password,
                'nama'     => $request->nama,
                'role'     => $request->role,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return response()->json(['success' => 'User berhasil ditambahkan!']);
        } else {
            // Jika gagal, kirim daftar error ke AJAX.
            return response()->json(['error' => $validator->errors()->all()], 422);
        }
    }

    public function edit($id)
    {
        // Ambil satu user berdasarkan id lalu kirim JSON untuk isi modal edit.
        $user = DB::table('users')->where('id', $id)->first();
        return response()->json(['data' => $user]);
    }

    public function update(Request $request)
    {
        // Ambil id lalu cari data lama di database.
        $id = $request->id;
        $existing = DB::table('users')->where('id', $id)->first();

        // Jika user tidak ditemukan, kirim error 404.
        if (!$existing) {
            return response()->json(['error' => ['User tidak ditemukan!']], 404);
        }

        // Pesan error validasi edit user.
        $message = [
            'username.required' => 'Username wajib diisi!',
            'username.unique'   => 'Username sudah ada!',
            'nama.required'     => 'Nama wajib diisi!',
            'role.required'     => 'Role wajib dipilih!',
            'role.in'           => 'Role harus admin atau kasir!',
        ];

        // Validasi edit: username unik kecuali id sendiri, nama wajib, role admin/kasir.
        $validator = Validator::make($request->all(), [
            'username' => 'required|unique:users,username,' . $id,
            'nama'     => 'required',
            'role'     => 'required|in:admin,kasir',
        ], $message);

        // Jika valid, siapkan data yang akan diupdate.
        if ($validator->passes()) {
            $update = [
                'username' => $request->username,
                'nama'     => $request->nama,
                'role'     => $request->role,
                'updated_at' => now(),
            ];

            // Password hanya ikut diupdate jika diisi (tidak kosong).
            if ($request->password != "") {
                $update['password'] = $request->password;
            }

            DB::table('users')->where('id', $id)->update($update);
            return response()->json(['success' => 'User berhasil diperbarui!']);
        } else {
            return response()->json(['error' => $validator->errors()->all()], 422);
        }
    }

    public function destroy($id)
    {
        // Cegah user menghapus akunnya sendiri yang sedang login.
        if (session('id_user') == $id) {
            return response()->json(['error' => ['Tidak bisa menghapus akun yang sedang login!']], 400);
        }

        // Hapus user berdasarkan id lalu kirim respon sukses.
        DB::table('users')->where('id', $id)->delete();
        return response()->json(['success' => 'User berhasil dihapus!']);
    }
}
