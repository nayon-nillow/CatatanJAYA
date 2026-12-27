@extends('air_minuman.layout')

@section('content')
<!-- Baris atas: tombol Kembali di kiri, tombol Bersihkan List di kanan -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="/" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    <button type="button" class="btn btn-warning" id="btnBersihkan">Bersihkan List</button>
</div>

<h5 class="mb-3 font-weight-bold text-gray-800">List Sudah Bayar</h5>

<input type="hidden" id="csrf" value="{{ Session::token() }}">

@forelse($data as $d)
<!-- Card hijau lembut untuk status sudah bayar -->
<div class="card-sudah">
    <div class="card-info-line"><strong>Tanggal List</strong>: {{ date('d-m-Y', strtotime($d->tanggal_list)) }}</div>
    <div class="card-info-line"><strong>Tanggal Bayar</strong>: {{ $d->tanggal_bayar ? date('d-m-Y', strtotime($d->tanggal_bayar)) : '-' }}</div>
    <div class="card-info-line"><strong>Nama</strong>: {{ $d->nama_pelanggan }}</div>
    <div class="card-info-line"><strong>Barang</strong>: {{ $d->varian_barang }}</div>
    <div class="card-info-line"><strong>Jumlah</strong>: {{ $d->jumlah_beli }}</div>
    <div class="card-info-line"><strong>Total</strong>: Rp {{ number_format($d->total_harga, 0, ',', '.') }}</div>

    <!-- Tombol Belum dibayar di pojok kanan bawah -->
    <button type="button" class="btn btn-danger btn-sm btn-action btn-belum-bayar"
        data-id="{{ $d->id }}">
        Belum dibayar
    </button>
</div>
@empty
<div class="alert alert-info text-center">Belum ada data di list sudah bayar.</div>
@endforelse

<!-- Modal validasi konfirmasi belum dibayar -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi</h5>
            </div>
            <div class="modal-body">
                Apakah benar pelanggan ini <strong>belum membayar</strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-dismiss="modal">Sudah</button>
                <button type="button" class="btn btn-danger" id="btnYaBelum">Belum</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal konfirmasi bersihkan list (pengganti confirm bawaan browser) -->
<div class="modal fade" id="modalBersihkan" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi</h5>
            </div>
            <div class="modal-body">
                Yakin ingin membersihkan seluruh <strong>list sudah bayar</strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning" id="btnYaBersihkan">Ya, Bersihkan</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-script')
<script>
    var selectedId = null;

    $(document).ready(function() {
        // Klik tombol "Belum dibayar" di card untuk menampilkan modal validasi.
        $('.btn-belum-bayar').click(function() {
            selectedId = $(this).data('id');
            $('#modalKonfirmasi').modal('show');
        });

        // Jika dikonfirmasi Belum, pindahkan kembali ke belum bayar lewat AJAX.
        $('#btnYaBelum').click(function() {
            $.ajax({
                url: "/ubah-status/" + selectedId,
                type: "POST",
                data: {
                    _token: $("#csrf").val(),
                    status: "belum"
                },
                success: function() {
                    $('#modalKonfirmasi').modal('hide');
                    window.location = "/sudah-bayar";
                },
                error: function() {
                    alert("Gagal mengubah status!");
                }
            });
        });

        // Klik tombol Bersihkan List -> tampilkan modal konfirmasi (bukan confirm browser).
        $('#btnBersihkan').click(function() {
            $('#modalBersihkan').modal('show');
        });

        // Jika dikonfirmasi Ya, hapus semua data sudah bayar lewat AJAX.
        $('#btnYaBersihkan').click(function() {
            $.ajax({
                url: "{{ route('air.bersih.sudah') }}",
                type: "POST",
                data: {
                    _token: $("#csrf").val()
                },
                success: function() {
                    $('#modalBersihkan').modal('hide');
                    window.location = "/sudah-bayar";
                },
                error: function() {
                    alert("Gagal membersihkan list!");
                }
            });
        });
    });
</script>
@endpush