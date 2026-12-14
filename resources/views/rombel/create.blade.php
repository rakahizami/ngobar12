@extends('layouts.app')

@section('title', 'Tambah Rombel')

@section('content')
    <div class="mb-4">
        <a class="text-decoration-none" href="{{ route('rombel.index') }}">← Kembali ke data rombel</a>
        <h1 class="h3 mt-3 mb-0">Tambah Rombel</h1>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('rombel.store') }}">
                @csrf
                @include('rombel.form', ['submitLabel' => 'Simpan Rombel'])
            </form>
        </div>
    </div>
@endsection
