@extends('master.master')
@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">History Transaksi</h1>

    <!-- Form filter tanggal: default kosong = tampil semua transaksi -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ url()->current() }}" method="GET" class="form-inline">
                <input type="date" name="tanggal" class="form-control mr-2" value="{{ $tanggal }}">
                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                <a href="{{ url()->current() }}" class="btn btn-secondary">Tampilkan Semua</a>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Penjualan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Uang Bayar</th>
                            <th>Kembalian</th>
                            <th>Keep Change</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loop semua transaksi hasil filter (atau semua jika tanggal kosong) -->
                        @forelse ($pesanan as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->kode_pesanan }}</td>
                            <td>{{ $p->nama_pelanggan ?? '-' }}</td>
                            <td>{{ $p->tanggal }}</td>
                            <td>Rp. {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                            <td>Rp. {{ number_format($p->uang_bayar, 0, ',', '.') }}</td>
                            <td>Rp. {{ number_format($p->kembalian, 0, ',', '.') }}</td>
                            <td>Rp. {{ number_format($p->keep_change ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <!-- Tombol Detail memicu AJAX modal sesuai role, Cetak buka struk di tab baru -->
                                <a onclick="javascript:void(0)" data-id="{{ $p->id }}" class="btn btn-info btn-sm detailPesanan">Detail</a>
                                <a href="/{{ session('role') }}/pesanan/struk/{{ $p->id }}" target="_blank" class="btn btn-secondary btn-sm">Cetak</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Tidak ada transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailModal" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Detail Transaksi</h4>
                </div>
                <div class="modal-body">
                    <p><strong>Kode Pesanan:</strong> <span id="det_kode"></span></p>
                    <p><strong>Pelanggan:</strong> <span id="det_pelanggan"></span></p>
                    <p><strong>Tanggal:</strong> <span id="det_tgl"></span></p>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Menu</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Catatan</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="det_body"></tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        var role = "{{ session('role') }}";

        // Klik Detail: ambil data transaksi via AJAX lalu tampilkan di modal.
        $('body').on('click', '.detailPesanan', function() {
            var id = $(this).data('id');
            $.ajax({
                url: "/" + role + "/history/detail/" + id,
                type: "GET",
                dataType: 'json',
                success: function(data) {
                    $('#detailModal').modal('show');
                    $('#det_kode').text(data.header.kode_pesanan);
                    $('#det_pelanggan').text(data.header.nama_pelanggan ?? '-');
                    $('#det_tgl').text(data.header.tanggal);
                    $('#det_body').empty();

                    $.each(data.detail, function(key, item) {
                        let row = '<tr>' +
                            '<td>' + item.nama_menu + '</td>' +
                            '<td>Rp. ' + parseInt(item.harga).toLocaleString('id-ID') + '</td>' +
                            '<td>' + item.jumlah + '</td>' +
                            '<td>' + item.catatan + '</td>' +
                            '<td>Rp. ' + parseInt(item.subtotal).toLocaleString('id-ID') + '</td>' +
                            '</tr>';
                        $('#det_body').append(row);
                    });
                }
            });
        });
    });
</script>
@endpush
@endsection