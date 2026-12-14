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
            <a class="card h-100 border-0 shadow-sm text-decoration-none text-reset" href="{{ route('rayon.index') }}">
                <div class="card-body">
                    <h2 class="h5">Data Rayon</h2>
                    <p class="text-secondary mb-2">Kelola rayon, PS, nomor PS, dan jumlah murid.</p>
                    <span class="fs-4 fw-semibold">{{ $jumlahRayon }}</span>
                    <span class="text-secondary">data rayon</span>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a class="card h-100 border-0 shadow-sm text-decoration-none text-reset" href="{{ route('rombel.index') }}">
                <div class="card-body">
                    <h2 class="h5">Data Rombel</h2>
                    <p class="text-secondary mb-2">Kelola rombel dan jumlah murid.</p>
                    <span class="fs-4 fw-semibold">{{ $jumlahRombel }}</span>
                    <span class="text-secondary">data rombel</span>
                </div>
            </a>
        </div>
    </div>
@endsection
