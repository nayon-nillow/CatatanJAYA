<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Kasir Tibal Garden</title>

    <link href="/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="/assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<!-- Body flex center membuat kotak login berada tepat di tengah layar -->

<body class="bg-gradient-primary" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9">

                <div class="card o-hidden border-0 shadow-lg">
                    <div class="card-body d-flex flex-column justify-content-center"
                        style="padding: 4.5rem 3.5rem; min-height: 520px;">

                        <div class="text-center mb-5">
                            <h1 class="h4 text-gray-900 font-weight-bold">Login Kasir Tibal Garden</h1>
                        </div>

                        <!-- Menampilkan pesan error jika username/password salah dari LoginController -->
                        @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <!-- Menampilkan daftar error validasi bawaan Laravel jika input kosong -->
                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 pl-3">
                                @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <!-- Form login dikirim POST ke route login.proses (LoginController@proses) -->
                        <form action="{{ route('login.proses') }}" method="POST">
                            @csrf
                            <div class="form-group mb-4">
                                <!-- Input username, value old() menjaga isian saat login gagal -->
                                <input type="text" name="username"
                                    class="form-control form-control-user"
                                    style="font-size: 1rem; padding: 1.2rem 1.25rem;"
                                    placeholder="Masukkan Username" value="{{ old('username') }}" required autofocus>
                            </div>
                            <div class="form-group mb-4">
                                <input type="password" name="password"
                                    class="form-control form-control-user"
                                    style="font-size: 1rem; padding: 1.2rem 1.25rem;"
                                    placeholder="Masukkan Password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-user btn-block"
                                style="font-size: 1rem; padding: 0.9rem;">
                                Login
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="/assets/vendor/jquery/jquery.min.js"></script>
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="/assets/js/sb-admin-2.min.js"></script>

</body>

</html>