@extends('layouts.app')

@section('title', 'Data Rayon')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-primary fw-semibold mb-1">DATA INDUK</p>
            <h1 class="h3 mb-0">Data Rayon</h1>
        </div>
        <a class="btn btn-primary" href="{{ route('rayon.create') }}">Tambah Rayon</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Rayon</th>
                        <th>PS</th>
                        <th>No. PS</th>
                        <th>Jumlah Murid</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rayons as $rayon)
                        <tr>
                            <td class="ps-4">{{ $rayons->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $rayon->rayon }}</td>
                            <td>{{ $rayon->ps }}</td>
                            <td>{{ $rayon->no_ps }}</td>
                            <td>{{ number_format($rayon->jumlah_murid_rayon, 0, ',', '.') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('rayon.edit', $rayon) }}">Ubah</a>
                                    <form method="POST" action="{{ route('rayon.destroy', $rayon) }}" onsubmit="return confirm('Hapus data rayon ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-center text-secondary">Belum ada data rayon. Klik “Tambah Rayon” untuk mulai mengisi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rayons->hasPages())
            <div class="card-body border-top">{{ $rayons->links() }}</div>
        @endif
    </div>
@endsection
