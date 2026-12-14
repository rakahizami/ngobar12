@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <p class="text-primary fw-semibold mb-1">NGOBAR</p>
        <h1 class="h3 mb-2">Dashboard</h1>
        <p class="text-secondary mb-0">Halo, {{ auth()->user()->name }}. Anda berhasil masuk.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Data Rayon</h2>
                    <p class="text-secondary mb-0">Tabel <code>tb_rayon</code> siap digunakan.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Data Rombel</h2>
                    <p class="text-secondary mb-0">Tabel <code>tb_rombel</code> siap digunakan.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
