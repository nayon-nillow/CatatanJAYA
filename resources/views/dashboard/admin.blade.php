@extends('master.master')

@section('judul', 'Dashboard Admin')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Dashboard Admin</h1>


<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <!-- Tombol menuju halaman rekapitulasi milik admin -->
                        <a class="btn btn-success btn-sm" href="/admin/rekap">Rekapitulasi</a>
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