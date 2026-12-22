@extends('master.master')
@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Rekapitulasi Harian</h1>

    <!-- Form filter tanggal: default berisi tanggal yang sedang aktif -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ url()->current() }}" method="GET" class="form-inline">
                <input type="date" name="tanggal" class="form-control mr-2" value="{{ $tanggal }}">
                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                <a href="{{ url()->current() }}" class="btn btn-secondary">Tampilkan Hari ini</a>
            </form>
        </div>
    </div>

    <p class="text-muted">Tanggal: {{ date('d F Y', strtotime($tanggal)) }}</p>

    <div class="row">
        <!-- Card 1: total pendapatan pada tanggal terpilih -->
        <div class="col-lg-4 mb-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h6 class="text-uppercase mb-1">Total Pendapatan</h6>
                    <h3 class="font-weight-bold mb-0">Rp. {{ number_format($totalOmset, 0, ',', '.') }}</h3>
                    <small>Pendapatan penjualan</small>
                </div>
            </div>
        </div>

        <!-- Card 2: jumlah transaksi pada tanggal terpilih -->
        <div class="col-lg-4 mb-4">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h6 class="text-uppercase mb-1">Jumlah Transaksi</h6>
                    <h3 class="font-weight-bold mb-0">{{ $jumlahTransaksi }} Transaksi</h3>
                    <small>Pada tanggal ini</small>
                </div>
            </div>
        </div>

        <!-- Card 3: total keep change (kotak terpisah dari laci) -->
        <div class="col-lg-4 mb-4">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <h6 class="text-uppercase mb-1">Pendapatan Keep Change</h6>
                    <h3 class="font-weight-bold mb-0">Rp. {{ number_format($totalKeepChange, 0, ',', '.') }}</h3>
                    <small>Masuk ke kotak Keep Change</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pencocokan Laci Kasir</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-4 mb-3">
                    <label>Target di Laci</label>
                    <!-- Target laci = total pendapatan saja, keep change sudah di kotak terpisah -->
                    <input type="text" class="form-control form-control-lg"
                        value="Rp. {{ number_format($targetFisik, 0, ',', '.') }}" readonly>
                    <small class="text-muted">= Total Pendapatan (Tanpa Keep Change)</small>
                </div>
                <div class="col-lg-4 mb-3">
                    <label>Uang di Laci</label>
                    <input type="text" inputmode="numeric" class="form-control form-control-lg"
                        id="uang_fisik" placeholder="Masukkan jumlah uang, contoh: 5000">
                </div>
                <div class="col-lg-4 mb-3">
                    <label>Selisih</label>
                    <input type="text" class="form-control form-control-lg" id="selisih" readonly>
                    <small class="text-muted" id="keterangan">-</small>
                </div>
            </div>

            <button type="button" class="btn btn-primary btn-lg mt-2" id="btn_cetak_rekap">
                Cetak Rekap
            </button>
        </div>
    </div>
</div>

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        // Nilai target laci dari controller, role untuk URL cetak, dan tanggal aktif.
        var targetFisik = JSON.parse('@json($targetFisik)');
        var role = "{{ session('role') }}";
        var tanggal = "{{ $tanggal }}";

        // Hitung selisih realtime saat kasir mengetik uang fisik laci.
        $("#uang_fisik").on('input keyup', function() {
            var raw = $(this).val().replace(/\D/g, '');
            $(this).val(raw);

            if (raw === "") {
                $("#selisih").val("");
                $("#keterangan").text("-");
                return;
            }

            var fisik = parseInt(raw) || 0;
            var selisih = fisik - targetFisik;
            var abs = Math.abs(selisih);
            var ket = "";

            if (selisih === 0) {
                ket = "Cocok";
            } else if (selisih > 0) {
                ket = "Lebih Rp. " + abs.toLocaleString('id-ID');
            } else {
                ket = "Kurang Rp. " + abs.toLocaleString('id-ID');
            }

            $("#selisih").val("Rp. " + abs.toLocaleString('id-ID'));
            $("#keterangan").text(ket);
        });

        // Buka halaman cetak dengan membawa tanggal aktif dan uang fisik.
        $("#btn_cetak_rekap").click(function() {
            var fisik = $("#uang_fisik").val().replace(/\D/g, '') || 0;
            window.open("/" + role + "/rekap/cetak?fisik=" + fisik + "&tanggal=" + tanggal, "_blank");
        });
    });
</script>
@endpush
@endsection