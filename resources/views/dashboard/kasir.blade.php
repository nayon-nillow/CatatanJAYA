@extends('master.master')

@section('judul', 'Dashboard Kasir')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Dashboard Kasir</h1>

<div class="row">

    <!-- Card Buat Pesanan: mengarah ke form kasir -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <a class="btn btn-primary btn-sm" href="/kasir/pesanan">Buat Pesanan</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Rekapitulasi: mengarah ke rekap harian kasir -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <a class="btn btn-success btn-sm" href="/kasir/rekap">Rekapitulasi</a>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection