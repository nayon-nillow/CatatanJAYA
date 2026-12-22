<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        // Ambil tanggal dari filter; kalau kosong pakai tanggal hari ini.
        $tanggal = $request->tanggal ? $request->tanggal : date('Y-m-d');

        // Hitung total pendapatan, keep change, dan jumlah transaksi pada tanggal tersebut.
        $totalOmset      = DB::table('pesanans')->where('tanggal', $tanggal)->sum('total_harga');
        $totalKeepChange = DB::table('pesanans')->where('tanggal', $tanggal)->sum('keep_change');
        $jumlahTransaksi = DB::table('pesanans')->where('tanggal', $tanggal)->count();

        // Target laci = total pendapatan saja, karena keep change disimpan di kotak terpisah.
        $targetFisik = $totalOmset;

        return view('dashboard.rekap', [
            'tanggal'         => $tanggal,
            'totalOmset'      => $totalOmset,
            'totalKeepChange' => $totalKeepChange,
            'jumlahTransaksi' => $jumlahTransaksi,
            'targetFisik'     => $targetFisik,
        ]);
    }

    public function cetak(Request $request)
    {
        // Tanggal cetak mengikuti filter yang dipilih, default hari ini.
        $tanggal = $request->tanggal ? $request->tanggal : date('Y-m-d');

        // Hitung ulang rekap khusus tanggal yang dicetak.
        $totalOmset      = DB::table('pesanans')->where('tanggal', $tanggal)->sum('total_harga');
        $totalKeepChange = DB::table('pesanans')->where('tanggal', $tanggal)->sum('keep_change');
        $jumlahTransaksi = DB::table('pesanans')->where('tanggal', $tanggal)->count();
        $targetFisik     = $totalOmset;

        // Ambil uang fisik dari input kasir lalu hitung selisih terhadap target laci.
        $uangFisik = (int) ($request->fisik ?? 0);
        $selisih   = $uangFisik - $targetFisik;

        // Ambil rincian transaksi hanya untuk tanggal tersebut.
        $transaksi = DB::table('pesanans')
            ->where('tanggal', $tanggal)
            ->orderBy('id', 'asc')
            ->get();

        return view('dashboard.cetak_rekap', [
            'tanggal'         => $tanggal,
            'totalOmset'      => $totalOmset,
            'totalKeepChange' => $totalKeepChange,
            'jumlahTransaksi' => $jumlahTransaksi,
            'targetFisik'     => $targetFisik,
            'uangFisik'       => $uangFisik,
            'selisih'         => $selisih,
            'transaksi'       => $transaksi,
        ]);
    }
}
