@extends('master.master')
@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kasir Tibal Garden</h1>

    <!-- Token CSRF untuk semua request AJAX di halaman ini -->
    <input type="hidden" name="_token" id="csrf" value="{{ Session::token() }}">

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pilih Menu</h6>
        </div>
        <div class="card-body">

            <!-- Input nama pelanggan, wajib diisi sebelum checkout -->
            <div class="form-group mb-3">
                <label>Nama Pelanggan</label>
                <input type="text" class="form-control" id="nama_pelanggan" placeholder="Contoh: Nayon" autocomplete="off">
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="form-group">
                        <label>Cari Menu</label>
                        <!-- Input autocomplete nama menu; kode_product disimpan di hidden -->
                        <input type="text" class="form-control" id="carimenu" placeholder="nama menu" autocomplete="off">
                        <input type="hidden" id="kode_product">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" class="form-control" id="kategori" readonly>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>Harga</label>
                        <input type="text" class="form-control" id="harga" readonly>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" class="form-control" id="jumlah" value="1" min="1">
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-group">
                        <label>Catatan / Variasi</label>
                        <input type="text" class="form-control" id="catatan" placeholder="Ice / Hot / Pedas">
                    </div>
                </div>
            </div>
            <!-- Tombol tambah ke list disabled sampai menu dipilih dari autocomplete -->
            <button type="button" class="btn btn-warning" id="tambah_pesanan" disabled>+ Tambah ke List</button>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pesanan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tabelPesanan">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Catatan</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <!-- Semua baris keranjang di-append oleh JS ke tbody ini -->
                    <tbody id="template"></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6" class="text-right">Total Tagihan :</th>
                            <th colspan="2" id="tampil_total">Rp. 0</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <!-- Tombol checkout disabled sampai ada baris di keranjang -->
            <button type="button" class="btn btn-success btn-lg btn-block mt-3" id="btn_checkout" disabled>Konfirmasi</button>
        </div>
    </div>

    <!-- Panel bayar yang muncul setelah tombol Konfirmasi diklik -->
    <div id="panel_checkout" style="display: none;">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body">
                        <h5>Total yang Harus Dibayar</h5>
                        <h2 class="font-weight-bold" id="total_bayar_card">Rp. 0</h2>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card bg-success text-white shadow">
                    <div class="card-body">
                        <div class="form-group">
                            <label>Uang Diberikan Pembeli (Rp)</label>
                            <!-- type text + inputmode numeric agar angka tidak berubah gara-gara scroll mouse -->
                            <input type="text" inputmode="numeric" autocomplete="off" class="form-control form-control-lg" id="uang_bayar" placeholder="Masukkan jumlah uang, contoh: 5000">
                        </div>
                        <div class="form-group">
                            <label>Kembalian</label>
                            <h2 class="font-weight-bold" id="tampil_kembalian">Rp. 0</h2>
                        </div>
                        <div class="form-check">
                            <!-- Jika dicentang, keep_change = nilai kembalian; jika tidak, 0 -->
                            <input type="checkbox" class="form-check-input" id="keep_change">
                            <label class="form-check-label" for="keep_change">Keep Change</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-body">
                <h5>Detail Pesanan Transaksi Ini:</h5>
                <ul id="list_checkout"></ul>
                <button type="button" class="btn btn-success btn-lg btn-block" id="konfirmasi_bayar">Konfirmasi & Simpan Transaksi</button>
            </div>
        </div>
    </div>
</div>

@push('page-script')
<script type="text/javascript">
    $(document).ready(function() {
        // Penghitung nomor baris keranjang dan total harga berjalan
        var row = 1;
        var total_keseluruhan = 0;

        // Autocomplete Cari Menu: AJAX ke route pesanan.cari (PesananController@cariMenu)
        $("#carimenu").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('pesanan.cari') }}",
                    type: 'post',
                    dataType: "json",
                    data: {
                        _token: $("#csrf").val(),
                        search: request.term
                    },
                    success: function(data) {
                        // Map data agar sesuai format jQuery UI: label & value, plus kode/harga/kategori
                        response($.map(data, function(item) {
                            return {
                                label: item.label,
                                value: item.label,
                                kode: item.value,
                                harga: item.harga,
                                kategori: item.kategori
                            };
                        }));
                    }
                });
            },
            // Saat user memilih item autocomplete, isi field otomatis dan aktifkan tombol tambah
            select: function(event, ui) {
                $('#carimenu').val(ui.item.label);
                $('#kode_product').val(ui.item.kode);
                $('#harga').val(ui.item.harga);
                $('#kategori').val(ui.item.kategori);
                $('#tambah_pesanan').prop('disabled', false);
                return false;
            }
        });

        // Jika user mengetik ulang manual, kosongkan data pilihan & matikan tombol tambah lagi
        $("#carimenu").on('keydown', function() {
            $('#kode_product').val('');
            $('#kategori').val('');
            $('#harga').val('');
            $('#tambah_pesanan').prop('disabled', true);
        });

        // Klik + Tambah ke List: validasi lalu append baris baru ke tabel keranjang
        $("#tambah_pesanan").click(function() {
            let nama = $("#carimenu").val();
            let kode = $("#kode_product").val();
            let kategori = $("#kategori").val() || "-";
            let harga = parseInt($("#harga").val()) || 0;
            let jumlah = parseInt($("#jumlah").val()) || 0;
            let catatan = $("#catatan").val() || "-";
            let subtotal = harga * jumlah;

            // Validasi ketat: harus pilih dari autocomplete dan harga/jumlah > 0
            if (nama == "" || !kode || harga <= 0 || jumlah <= 0) {
                alert("Silakan pilih menu dari daftar terlebih dahulu dan isi jumlah dengan benar!");
                return;
            }

            // HTML baris baru: input array [] agar semua baris terkirim sekaligus saat checkout
            let newRowHtml = '<tr>' +
                '<td><input type="text" class="form-control" name="nomor[]" value="' + row + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="nama_menu[]" value="' + nama + '" readonly>' +
                '<input type="hidden" name="kode_product[]" value="' + kode + '"></td>' +
                '<td><input type="text" class="form-control" value="' + kategori + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="harga[]" value="' + harga + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="jumlah[]" value="' + jumlah + '" readonly></td>' +
                '<td><input type="text" class="form-control" name="catatan[]" value="' + catatan + '" readonly></td>' +
                '<td><input type="text" class="form-control subtotal-input" value="' + subtotal + '" readonly></td>' +
                '<td><button type="button" class="btn btn-danger btn-sm hapus-baris">Hapus</button></td>' +
                '</tr>';

            $("#template").append(newRowHtml);
            row++;

            // Update total di tampilan dan aktifkan tombol checkout
            total_keseluruhan += subtotal;
            $("#tampil_total").html("Rp. " + total_keseluruhan.toLocaleString('id-ID'));
            $("#total_bayar_card").html("Rp. " + total_keseluruhan.toLocaleString('id-ID'));
            $("#btn_checkout").prop('disabled', false);

            // Reset form input menu & matikan lagi tombol tambah
            $("#carimenu").val("");
            $("#kode_product").val("");
            $("#kategori").val("");
            $("#harga").val("");
            $("#jumlah").val("1");
            $("#catatan").val("");
            $("#tambah_pesanan").prop('disabled', true);
        });

        // Klik Hapus baris: kurangi total sebesar subtotal baris, lalu hapus barisnya
        $('body').on('click', '.hapus-baris', function() {
            let subtotal = parseInt($(this).closest('tr').find('.subtotal-input').val());
            total_keseluruhan -= subtotal;
            $(this).closest('tr').remove();

            $("#tampil_total").html("Rp. " + total_keseluruhan.toLocaleString('id-ID'));
            $("#total_bayar_card").html("Rp. " + total_keseluruhan.toLocaleString('id-ID'));

            // Jika keranjang kosong, matikan tombol checkout & tutup panel bayar
            if ($("#template tr").length === 0) {
                $("#btn_checkout").prop('disabled', true);
                $("#panel_checkout").slideUp();
            }
        });

        // Klik Konfirmasi: validasi nama pelanggan, lalu tampilkan panel checkout
        $("#btn_checkout").click(function() {
            if ($("#nama_pelanggan").val() == "") {
                alert("Isi Nama Pelanggan terlebih dahulu!");
                $("#nama_pelanggan").focus();
                return;
            }
            $("#panel_checkout").slideDown();
            $("#list_checkout").empty();

            // Tampilkan ringkasan item pesanan di panel
            $("#template tr").each(function() {
                let nama = $(this).find('input[name="nama_menu[]"]').val();
                let jumlah = $(this).find('input[name="jumlah[]"]').val();
                let catatan = $(this).find('input[name="catatan[]"]').val();
                $("#list_checkout").append('<li>' + nama + ' (' + jumlah + ') - Catatan: ' + catatan + '</li>');
            });
        });

        // Hitung kembalian real-time saat kasir mengetik uang bayar
        $("#uang_bayar").on('input keyup', function() {
            // Bersihkan semua karakter selain angka agar input rapi
            let raw = $(this).val().replace(/\D/g, '');
            $(this).val(raw);
            let bayar = parseInt(raw) || 0;
            let kembalian = bayar - total_keseluruhan;

            if (kembalian < 0) {
                $("#tampil_kembalian").html("Uang Kurang!");
            } else {
                $("#tampil_kembalian").html("Rp. " + kembalian.toLocaleString('id-ID'));
            }
        });

        // Klik Konfirmasi & Simpan Transaksi: kirim semua data keranjang ke PesananController@store
        $("#konfirmasi_bayar").click(function() {
            let nama_pelanggan = $("#nama_pelanggan").val();
            let bayar = parseInt($("#uang_bayar").val().replace(/\D/g, '')) || 0;
            let kembalian = bayar - total_keseluruhan;

            // Validasi sebelum kirim: nama pelanggan & uang bayar harus cukup
            if (nama_pelanggan == "") {
                alert("Nama pelanggan wajib diisi!");
                return;
            }
            if (bayar < total_keseluruhan) {
                alert("Uang pembeli kurang!");
                return;
            }

            // Kumpulkan seluruh baris keranjang ke dalam array
            let kode_product = [],
                nama_menu = [],
                harga = [],
                jumlah = [],
                subtotal = [],
                catatan = [];
            $("#template tr").each(function() {
                kode_product.push($(this).find('input[name="kode_product[]"]').val());
                nama_menu.push($(this).find('input[name="nama_menu[]"]').val());
                harga.push($(this).find('input[name="harga[]"]').val());
                jumlah.push($(this).find('input[name="jumlah[]"]').val());
                subtotal.push($(this).find('.subtotal-input').val());
                catatan.push($(this).find('input[name="catatan[]"]').val());
            });

            // Jika Keep Change dicentang, simpan nilai kembalian; kalau tidak, 0
            let keep_change = $("#keep_change").is(':checked') ? kembalian : 0;

            $.ajax({
                url: "{{ route('pesanan.simpan') }}",
                type: "POST",
                data: {
                    _token: $("#csrf").val(),
                    nama_pelanggan: nama_pelanggan,
                    total_harga: total_keseluruhan,
                    uang_bayar: bayar,
                    keep_change: keep_change,
                    kode_product: kode_product,
                    nama_menu: nama_menu,
                    harga: harga,
                    jumlah: jumlah,
                    subtotal: subtotal,
                    catatan: catatan
                },
                success: function(response) {
                    // Jika berhasil, tampilkan alert lalu reload halaman kasir
                    alert("Transaksi Berhasil Disimpan!");
                    window.location = "/kasir/pesanan";
                },
                error: function(response) {
                    alert("Terjadi kesalahan saat menyimpan transaksi!");
                }
            });
        });
    });
</script>
@endpush
@endsection