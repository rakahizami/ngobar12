@extends('layouts.app')

@section('title', 'Ubah Rayon')

@section('content')
    <div class="mb-4">
        <a class="text-decoration-none" href="{{ route('rayon.index') }}">← Kembali ke data rayon</a>
        <h1 class="h3 mt-3 mb-0">Ubah Rayon</h1>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('rayon.update', $rayon) }}">
                @csrf
                @method('PUT')
                @include('rayon.form', ['submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
