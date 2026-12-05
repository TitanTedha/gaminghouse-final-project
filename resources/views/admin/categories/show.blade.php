@extends('layouts.app')

@section('title', 'Detail Kategori — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Detail Kategori: {{ $category->name }}</h4>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <p class="mb-1"><strong>Status:</strong> {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</p>
        <p class="mb-0"><strong>Deskripsi:</strong> {{ $category->description ?? '-' }}</p>
    </div>
</div>

<h5 class="fw-bold mb-2">Daftar Unit / Station di Kategori Ini ({{ $category->stations->count() }})</h5>
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Unit</th>
                    <th>Spesifikasi</th>
                    <th>Tarif / Jam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($category->stations as $station)
                    <tr>
                        <td class="fw-semibold">{{ $station->name }}</td>
                        <td class="small">{{ $station->specifications ?? '-' }}</td>
                        <td>Rp {{ number_format($station->hourly_rate, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $station->status === 'available' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($station->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">Belum ada station pada kategori ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
