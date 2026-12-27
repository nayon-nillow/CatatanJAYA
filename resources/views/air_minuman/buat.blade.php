@extends('air_minuman.layout')

@section('content')
<!-- Tombol kembali ke dashboard -->
<a href="/" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Buat List Air Minuman</h6>
    </div>
    <div class="card-body">

        <input type="hidden" id="csrf" value="{{ Session::token() }}">

        <!-- Input Nama Pelanggan (wajib diisi, boleh sama/duplikat) -->
        <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" class="form-control" id="nama_pelanggan" placeholder="Contoh: Putra">
        </div>

        <!-- Varian Barang (select seperti pilih role) -->
        <div class="form-group">
            <label>Varian Barang</label>
            <select class="form-control" id="varian_barang">
                <option value="">- Pilih Varian -</option>
                @foreach($varianHarga as $nama => $harga)
                <option value="{{ $nama }}" data-harga="{{ $harga }}">{{ $nama }}</option>
                @endforeach
            </select>
        </div>

        <!-- Harga satuan otomatis mengikuti varian -->
        <div class="form-group">
            <label>Harga Satuan</label>
            <input type="text" class="form-control" id="harga_satuan" readonly placeholder="Rp.0">
        </div>

        <!-- Jumlah beli -->
        <div class="form-group">
            <label>Jumlah Beli</label>
            <input type="number" class="form-control" id="jumlah_beli" min="1" value="">
        </div>

        <!-- Pilihan status: dua tombol, hanya bisa pilih salah satu -->
        <div class="form-group">
            <label>Sudah dibayar?</label><br>
            <span class="pilih-status" id="btnSudah" data-status="sudah">Sudah</span>
            <span class="pilih-status" id="btnBelum" data-status="belum">Belum</span>
            <input type="hidden" id="status" value="">
        </div>

        <!-- Tombol Tambah ke list -->
        <button type="button" class="btn btn-primary btn-block" id="tambah_list">Tambah ke list</button>

    </div>
</div>
@endsection

@push('page-script')
<script>
    $(document).ready(function() {
        // Saat varian dipilih, isi harga satuan otomatis.
        $('#varian_barang').change(function() {
            var harga = $(this).find(':selected').data('harga') || '';
            $('#harga_satuan').val(harga ? 'Rp ' + parseInt(harga).toLocaleString('id-ID') : '');
        });

        // Pilih status Sudah atau Belum (tidak bisa dua-duanya).
        $('#btnSudah').click(function() {
            $('#status').val('sudah');
            $('#btnSudah').addClass('active-sudah');
            $('#btnBelum').removeClass('active-belum');
        });
        $('#btnBelum').click(function() {
            $('#status').val('belum');
            $('#btnBelum').addClass('active-belum');
            $('#btnSudah').removeClass('active-sudah');
        });

        // Klik Tambah ke list: validasi lalu kirim via AJAX.
        $('#tambah_list').click(function() {
            var nama = $('#nama_pelanggan').val();
            var varian = $('#varian_barang').val();
            var jumlah = $('#jumlah_beli').val();
            var status = $('#status').val();

            if (nama == '') {
                alert('Nama pelanggan wajib diisi!');
                return;
            }
            if (varian == '') {
                alert('Varian barang wajib dipilih!');
                return;
            }
            if (jumlah == '' || parseInt(jumlah) < 1) {
                alert('Jumlah beli minimal 1!');
                return;
            }
            if (status == '') {
                alert('Pilih status sudah atau belum dibayar!');
                return;
            }

            $.ajax({
                url: "{{ route('air.simpan') }}",
                type: "POST",
                data: {
                    _token: $("#csrf").val(),
                    nama_pelanggan: nama,
                    varian_barang: varian,
                    jumlah_beli: jumlah,
                    status: status
                },
                success: function(response) {
                    alert("Data berhasil ditambahkan ke list!");
                    window.location = "/buat-list";
                },
                error: function(response) {
                    if (response.responseJSON && response.responseJSON.error) {
                        $.each(response.responseJSON.error, function(key, value) {
                            alert(value);
                        });
                    } else {
                        alert("Terjadi kesalahan!");
                    }
                }
            });
        });
    });
</script>
@endpush