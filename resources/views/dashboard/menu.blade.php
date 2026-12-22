@extends('master.master')
@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Data Menu</h1>

    <!-- Tombol untuk membuka modal tambah menu -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <button type="button" class="btn btn-primary" id="muncul_modal">
                    Tambah Menu
                </button>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Menu</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Product</th>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loop data menu dari MenuController@index -->
                        @foreach ($menu as $m)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $m->kode_product }}</td>
                            <td>{{ $m->nama }}</td>
                            <td>Rp. {{ number_format($m->harga, 0, ',', '.') }}</td>
                            <td>{{ ucfirst($m->kategori) }}</td>
                            <td>
                                <!-- data-id dipakai JS untuk ambil data edit / hapus -->
                                <a onclick="javascript:void(0)" data-id="{{ $m->id }}" class="btn btn-warning btn-sm editMenu">Edit</a>
                                <a onclick="javascript:void(0)" data-id="{{ $m->id }}" class="btn btn-danger btn-sm deleteMenu">Hapus</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal dipakai bersama untuk Tambah & Edit menu -->
    <div class="modal fade" id="addMenuModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Menu</h4>
                </div>
                <div class="modal-body">
                    <!-- ver: 0 = tambah, 1 = edit; id_menu diisi saat edit; csrf untuk keamanan POST -->
                    <input type="hidden" name="ver" id="ver" value="0">
                    <input type="hidden" name="id" id="id_menu">
                    <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">

                    <div class="form-group">
                        <label>Kode Product</label>
                        <input type="text" class="form-control" id="kode_product" placeholder="Contoh: MN-01">
                    </div>
                    <div class="form-group">
                        <label>Nama Menu</label>
                        <input type="text" class="form-control" id="nama" placeholder="Contoh: Chocolatos Matcha">
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" class="form-control" id="harga" placeholder="Contoh: 15000">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select class="form-control" id="kategori">
                            <option value="">- Pilih Kategori -</option>
                            <option value="makanan">Makanan</option>
                            <option value="minuman">Minuman</option>
                            <option value="snack">Snack</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-block" id="simpan_menu">Tambahkan</button>
                    <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Kembali</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        // Buka modal dalam mode Tambah: kosongkan form dan set ver = 0
        $('#muncul_modal').click(function() {
            $('#addMenuModal').modal('show');
            $('#ver').val("0");
            $('#simpan_menu').html('Tambahkan');
            $('.modal-title').html('Tambah Menu');
            $('#kode_product').val("").removeAttr('readonly');
            $('#nama').val("");
            $('#harga').val("");
            $('#kategori').val("");
        });

        // Simpan data (tambah atau update) lewat AJAX ke MenuController
        $('#simpan_menu').click(function() {
            let kode_product = $('#kode_product').val();
            let nama = $('#nama').val();
            let harga = $('#harga').val();
            let kategori = $('#kategori').val();
            let ver = $('#ver').val();
            let id = $('#id_menu').val();

            // Tentukan URL berdasarkan mode (0 = tambah, 1 = update)
            let url = (ver == "0") ? "/admin/menu/tambah" : "/admin/menu/update";

            $.ajax({
                url: url,
                type: "POST",
                data: {
                    _token: $("#csrf").val(),
                    id: id,
                    kode_product: kode_product,
                    nama: nama,
                    harga: harga,
                    kategori: kategori
                },
                success: function(data) {
                    alert(ver == "0" ? 'Sukses Tambah Menu' : 'Menu berhasil diupdate!');
                    window.location = "/admin/menu";
                },
                error: function(response) {
                    // Tampilkan pesan error validasi satu per satu
                    if (response.responseJSON && response.responseJSON.error) {
                        let data = response.responseJSON.error;
                        $.each(data, function(key, value) {
                            alert(value);
                        });
                    }
                }
            });
        });

        // Klik tombol Edit: ambil data lama via AJAX lalu isi form modal
        $('body').on('click', '.editMenu', function() {
            var id = $(this).data('id');
            $.ajax({
                url: "/admin/menu/edit/" + id,
                type: "GET",
                dataType: 'json',
                success: function(data) {
                    $('#addMenuModal').modal('show');
                    $('#simpan_menu').html('Simpan Edit');
                    $('#ver').val("1");
                    $('.modal-title').html('Edit Menu');
                    $('#id_menu').val(data.data.id);
                    // Kode product dikunci saat edit agar tidak berubah
                    $('#kode_product').val(data.data.kode_product).attr('readonly', true);
                    $('#nama').val(data.data.nama);
                    $('#harga').val(data.data.harga);
                    $('#kategori').val(data.data.kategori);
                }
            });
        });

        // Klik tombol Hapus: konfirmasi lalu kirim DELETE ke controller
        $('body').on('click', '.deleteMenu', function() {
            var id = $(this).data('id');
            if (confirm("Yakin ingin menghapus menu ini?")) {
                $.ajax({
                    type: "DELETE",
                    url: "/admin/menu/delete/" + id,
                    data: {
                        _token: $("#csrf").val()
                    },
                    success: function() {
                        window.location = "/admin/menu";
                    }
                });
            }
        });
    });
</script>
@endpush
@endsection