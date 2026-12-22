<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function proses(Request $request)
    {
        // Validasi agar username dan password tidak boleh kosong.
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi!',
            'password.required' => 'Password wajib diisi!',
        ]);

        // Cek langsung ke tabel users apakah username dan password cocok.
        $user = DB::table('users')
            ->where('username', $request->username)
            ->where('password', $request->password)
            ->first();

        // Jika tidak ketemu, balik ke halaman login sambil membawa pesan error.
        if (!$user) {
            return back()->with('error', 'Username atau Password salah!')->withInput();
        }

        // Simpan data login ke session agar bisa dipakai di halaman lain.
        session([
            'login'    => true,
            'id_user'  => $user->id,
            'username' => $user->username,
            'nama'     => $user->nama,
            'role'     => $user->role,
        ]);

        // Arahkan ke dashboard admin jika role-nya admin.
        if ($user->role === 'admin') {
            return redirect('/admin');
        }

        // Selain admin (kasir), arahkan ke dashboard kasir.
        return redirect('/kasir');
    }
}
