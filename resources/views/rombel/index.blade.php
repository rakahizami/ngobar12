@extends('layouts.app')

@section('title', 'Data Rombel')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-primary fw-semibold mb-1">DATA INDUK</p>
            <h1 class="h3 mb-0">Data Rombel</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('rombel.create') }}">Tambah Rombel</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Rombel</th>
                        <th>Jumlah Murid</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rombels as $rombel)
                        <tr>
                            <td class="ps-4">{{ $rombels->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $rombel->rombel }}</td>
                            <td>{{ number_format($rombel->jumlah_murid_rombel, 0, ',', '.') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('rombel.edit', $rombel) }}">Ubah</a>
                                    <form method="POST" action="{{ route('rombel.destroy', $rombel) }}" onsubmit="return confirm('Hapus data rombel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-5 text-center text-secondary">Belum ada data rombel. Klik “Tambah Rombel” untuk mulai mengisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rombels->hasPages())
            <div class="card-body border-top">{{ $rombels->links() }}</div>
        @endif
    </div>
@endsection
