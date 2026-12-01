@extends('layouts.master')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <p>ini adalah halaman laporan</p>
            <a href="/admin/laporan/barang" class="btn btn-primary" target="_blank">
                CETAK LAPORAN BARANG
            </a>
        </div>
    </div>
@endsection
