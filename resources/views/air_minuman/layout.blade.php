<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Putra Jaya Gas</title>

    <!-- Pakai SB Admin CSS yang sudah ada di project -->
    <link href="/assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fc;
        }

        .app-header {
            background: #fff;
            border-bottom: 1px solid #e3e6f0;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .app-header .title {
            font-weight: 700;
            font-size: 18px;
            color: #333;
        }

        .btn-toggle {
            border: none;
            background: transparent;
            font-size: 22px;
            color: #333;
            cursor: pointer;
        }

        /* Sidebar default tersembunyi, memanjang dari kiri saat aktif */
        .side-menu {
            position: fixed;
            top: 0;
            left: 0;
            width: 230px;
            height: 100%;
            background: #4e73df;
            color: #fff;
            transform: translateX(-100%);
            transition: transform 0.25s ease;
            z-index: 1040;
            padding-top: 20px;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.2);
        }

        .side-menu.open {
            transform: translateX(0);
        }

        .side-menu .logo {
            text-align: center;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .side-menu a {
            display: block;
            padding: 12px 20px;
            color: #fff;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        .side-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Overlay gelap saat sidebar terbuka */
        .side-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 1035;
            display: none;
        }

        .side-overlay.show {
            display: block;
        }

        .content-wrap {
            padding: 18px 14px;
            max-width: 720px;
            margin: 0 auto;
        }

        /* Tombol besar di dashboard */
        .menu-box {
            display: block;
            width: 100%;
            background: #fff;
            border: 2px solid #d1d3e2;
            border-radius: 10px;
            padding: 22px 16px;
            font-size: 20px;
            font-weight: 600;
            text-align: center;
            color: #333;
            margin-bottom: 18px;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .menu-box:hover {
            background: #f1f3f9;
            text-decoration: none;
        }

        /* Card list belum bayar (merah lembut) dengan ruang bawah untuk tombol */
        .card-belum {
            background: #f8d7da;
            border: 1px solid #f5c2c7;
            color: #58151c;
            border-radius: 10px;
            padding: 14px 16px 55px 16px;
            margin-bottom: 14px;
            position: relative;
        }

        /* Card list sudah bayar (hijau lembut) dengan ruang bawah untuk tombol */
        .card-sudah {
            background: #d1e7dd;
            border: 1px solid #badbcc;
            color: #0f5132;
            border-radius: 10px;
            padding: 14px 16px 55px 16px;
            margin-bottom: 14px;
            position: relative;
        }

        /* Tombol aksi menempel di pojok kanan bawah card tanpa menutupi teks */
        .card-belum .btn-action,
        .card-sudah .btn-action {
            position: absolute;
            right: 14px;
            bottom: 14px;
            font-size: 13px;
            padding: 5px 12px;
            border-radius: 6px;
        }

        .card-info-line {
            margin-bottom: 3px;
            font-size: 14px;
        }

        .card-info-line strong {
            display: inline-block;
            min-width: 110px;
        }

        /* Tombol pilihan status di form Buat List */
        .pilih-status {
            display: inline-block;
            padding: 10px 26px;
            border-radius: 8px;
            border: 2px solid #ccc;
            background: #fff;
            font-weight: 600;
            cursor: pointer;
            margin-right: 10px;
            user-select: none;
        }

        .pilih-status.active-sudah {
            background: #28a745;
            border-color: #28a745;
            color: #fff;
        }

        .pilih-status.active-belum {
            background: #dc3545;
            border-color: #dc3545;
            color: #fff;
        }
    </style>
</head>

<body>

    <!-- Header dengan ikon garis 3 (hamburger) -->
    <div class="app-header">
        <button class="btn-toggle" id="btnSidebar"><i class="fas fa-bars"></i></button>
        <div class="title">Putra Jaya Gas</div>
        <div style="width: 26px;"></div>
    </div>

    <!-- Overlay dan sidebar -->
    <div class="side-overlay" id="sideOverlay"></div>
    <div class="side-menu" id="sideMenu">
        <div class="logo">
            <i class="fas fa-tint"></i>
        </div>
        <a href="/"><i class="fas fa-tint mr-2"></i> Air Minuman</a>
    </div>

    <!-- Isi halaman -->
    <div class="content-wrap">
        @yield('content')
    </div>

    <!-- jQuery & Bootstrap -->
    <script src="/assets/vendor/jquery/jquery.min.js"></script>
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        // Buka/tutup sidebar saat tombol ☰ dan overlay diklik.
        $(document).ready(function() {
            $('#btnSidebar').click(function() {
                $('#sideMenu').toggleClass('open');
                $('#sideOverlay').toggleClass('show');
            });
            $('#sideOverlay').click(function() {
                $('#sideMenu').removeClass('open');
                $('#sideOverlay').removeClass('show');
            });
        });
    </script>

    @stack('page-script')
</body>

</html>