@extends('layouts.app')

@section('title', 'Ubah Rombel')

@section('content')
    <div class="mb-4">
        <a class="text-decoration-none" href="{{ route('rombel.index') }}">← Kembali ke data rombel</a>
        <h1 class="h3 mt-3 mb-0">Ubah Rombel</h1>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('rombel.update', $rombel) }}">
                @csrf
                @method('PUT')
                @include('rombel.form', ['submitLabel' => 'Simpan Perubahan'])
            </form>
        </div>
    </div>
@endsection
