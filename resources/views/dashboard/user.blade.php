@extends('master.master')
@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola User</h1>

    <!-- Tombol untuk membuka modal tambah user -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <button type="button" class="btn btn-primary" id="muncul_modal">
                    Tambah User
                </button>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Loop data user dari UserController@index -->
                        @foreach ($users as $u)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $u->username }}</td>
                            <td>{{ $u->nama }}</td>
                            <td>{{ ucfirst($u->role) }}</td>
                            <td>
                                <!-- data-id dipakai JS untuk ambil data edit / hapus -->
                                <a onclick="javascript:void(0)" data-id="{{ $u->id }}" class="btn btn-warning btn-sm editUser">Edit</a>
                                <a onclick="javascript:void(0)" data-id="{{ $u->id }}" class="btn btn-danger btn-sm deleteUser">Hapus</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal dipakai bersama untuk Tambah & Edit user -->
    <div class="modal fade" id="addUserModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah User</h4>
                </div>
                <div class="modal-body">
                    <!-- ver: 0 = tambah, 1 = edit; id_user diisi saat edit; csrf untuk keamanan POST -->
                    <input type="hidden" name="ver" id="ver" value="0">
                    <input type="hidden" name="id" id="id_user">
                    <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" id="username" placeholder="Contoh: kasir1">
                    </div>
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" class="form-control" id="nama" placeholder="Contoh: Nayon">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="text" class="form-control" id="password" placeholder="Password">
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select class="form-control" id="role">
                            <option value="">- Pilih Role -</option>
                            <option value="admin">Admin</option>
                            <option value="kasir">Kasir</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-block" id="simpan_user">Tambahkan</button>
                    <button type="button" class="btn btn-secondary btn-block" data-dismiss="modal">Kembali</button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        // Buka modal dalam mode Tambah: reset form dan set ver = 0
        $('#muncul_modal').click(function() {
            $('#addUserModal').modal('show');
            $('#ver').val("0");
            $('#simpan_user').html('Tambahkan');
            $('.modal-title').html('Tambah User');
            $('#username').val("");
            $('#nama').val("");
            $('#password').val("");
            $('#role').val("");
        });

        // Simpan data (tambah/update) via AJAX ke UserController
        $('#simpan_user').click(function() {
            let username = $('#username').val();
            let nama = $('#nama').val();
            let password = $('#password').val();
            let role = $('#role').val();
            let ver = $('#ver').val();
            let id = $('#id_user').val();

            // Tentukan URL berdasarkan mode (0 = tambah, 1 = update)
            let url = (ver == "0") ? "/admin/user/tambah" : "/admin/user/update";

            $.ajax({
                url: url,
                type: "POST",
                data: {
                    _token: $("#csrf").val(),
                    id: id,
                    username: username,
                    nama: nama,
                    password: password,
                    role: role
                },
                success: function(data) {
                    alert(ver == "0" ? 'Sukses Tambah User' : 'User berhasil diupdate!');
                    window.location = "/admin/user";
                },
                error: function(response) {
                    // Tampilkan daftar error validasi satu per satu
                    if (response.responseJSON && response.responseJSON.error) {
                        let data = response.responseJSON.error;
                        $.each(data, function(key, value) {
                            alert(value);
                        });
                    }
                }
            });
        });

        // Klik tombol Edit: ambil data user via AJAX lalu isi form modal
        $('body').on('click', '.editUser', function() {
            var id = $(this).data('id');
            $.ajax({
                url: "/admin/user/edit/" + id,
                type: "GET",
                dataType: 'json',
                success: function(data) {
                    $('#addUserModal').modal('show');
                    $('#simpan_user').html('Simpan Edit');
                    $('#ver').val("1");
                    $('.modal-title').html('Edit User');
                    $('#id_user').val(data.data.id);
                    $('#username').val(data.data.username);
                    $('#nama').val(data.data.nama);
                    // Password dikosongkan; jika diisi saat update, baru diganti
                    $('#password').val("");
                    $('#role').val(data.data.role);
                }
            });
        });

        // Klik tombol Hapus: konfirmasi lalu kirim DELETE ke controller
        $('body').on('click', '.deleteUser', function() {
            var id = $(this).data('id');
            if (confirm("Yakin ingin menghapus user ini?")) {
                $.ajax({
                    type: "DELETE",
                    url: "/admin/user/delete/" + id,
                    data: {
                        _token: $("#csrf").val()
                    },
                    success: function() {
                        window.location = "/admin/user";
                    },
                    error: function(response) {
                        // Contoh kasus: menghapus akun sendiri akan ditolak controller
                        if (response.responseJSON && response.responseJSON.error) {
                            alert(response.responseJSON.error[0]);
                        }
                    }
                });
            }
        });
    });
</script>
@endpush
@endsection