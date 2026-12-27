@extends('air_minuman.layout')

@section('content')
<!-- Baris atas: tombol Kembali di kiri, tombol Bersihkan List di kanan -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="/" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    <button type="button" class="btn btn-warning" id="btnBersihkan">Bersihkan List</button>
</div>

<h5 class="mb-3 font-weight-bold text-gray-800">List Belum Bayar</h5>

<input type="hidden" id="csrf" value="{{ Session::token() }}">

@forelse($data as $d)
<!-- Card merah lembut untuk status belum bayar -->
<div class="card-belum">
    <div class="card-info-line"><strong>Tanggal</strong>: {{ date('d-m-Y', strtotime($d->tanggal_list)) }}</div>
    <div class="card-info-line"><strong>Nama</strong>: {{ $d->nama_pelanggan }}</div>
    <div class="card-info-line"><strong>Barang</strong>: {{ $d->varian_barang }}</div>
    <div class="card-info-line"><strong>Jumlah</strong>: {{ $d->jumlah_beli }}</div>
    <div class="card-info-line"><strong>Uang yg harus dibayar</strong>: Rp {{ number_format($d->total_harga, 0, ',', '.') }}</div>

    <!-- Tombol Sudah dibayar di pojok kanan bawah -->
    <button type="button" class="btn btn-success btn-sm btn-action btn-sudah-bayar"
        data-id="{{ $d->id }}">
        Sudah dibayar
    </button>
</div>
@empty
<div class="alert alert-info text-center">Belum ada data di list belum bayar.</div>
@endforelse

<!-- Modal validasi konfirmasi sudah dibayar -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi</h5>
            </div>
            <div class="modal-body">
                Apakah benar pelanggan ini <strong>sudah membayar</strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btnYaSudah">Sudah</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Belum</button>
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
                Yakin ingin membersihkan seluruh <strong>list belum bayar</strong>?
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
        // Klik tombol "Sudah dibayar" di card untuk menampilkan modal validasi.
        $('.btn-sudah-bayar').click(function() {
            selectedId = $(this).data('id');
            $('#modalKonfirmasi').modal('show');
        });

        // Jika dikonfirmasi Sudah, pindahkan status ke sudah bayar lewat AJAX.
        $('#btnYaSudah').click(function() {
            $.ajax({
                url: "/ubah-status/" + selectedId,
                type: "POST",
                data: {
                    _token: $("#csrf").val(),
                    status: "sudah"
                },
                success: function() {
                    $('#modalKonfirmasi').modal('hide');
                    window.location = "/belum-bayar";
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

        // Jika dikonfirmasi Ya, hapus semua data belum bayar lewat AJAX.
        $('#btnYaBersihkan').click(function() {
            $.ajax({
                url: "{{ route('air.bersih.belum') }}",
                type: "POST",
                data: {
                    _token: $("#csrf").val()
                },
                success: function() {
                    $('#modalBersihkan').modal('hide');
                    window.location = "/belum-bayar";
                },
                error: function() {
                    alert("Gagal membersihkan list!");
                }
            });
        });
    });
</script>
@endpush