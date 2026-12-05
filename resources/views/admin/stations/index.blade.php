@extends('layouts.app')

@section('title', 'Manajemen Stations — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Daftar Unit / Station</h4>
    <a href="{{ route('admin.stations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Station
    </a>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form action="{{ route('admin.stations.index') }}" method="GET" class="row g-2">
            <div class="col-md-6">
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <a href="{{ route('admin.stations.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 90px;">Foto</th>
                    <th>Nama Unit</th>
                    <th>Kategori</th>
                    <th>Tarif / Jam</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stations as $station)
                    <tr>
                        <td>
                            @if($station->image)
                                <img src="{{ asset('storage/' . $station->image) }}" alt="{{ $station->name }}" class="rounded" style="width: 70px; height: 50px; object-fit: cover;">
                            @else
                                <span class="badge bg-secondary">No Image</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $station->name }}</div>
                            <div class="small text-muted">{{ Str::limit($station->specifications, 50) }}</div>
                        </td>
                        <td><span class="badge bg-primary">{{ $station->category->name }}</span></td>
                        <td class="fw-semibold">Rp {{ number_format($station->hourly_rate, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $station->status === 'available' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($station->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.stations.show', $station->id) }}" class="btn btn-sm btn-outline-info">Detail</a>
                            <a href="{{ route('admin.stations.edit', $station->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.stations.destroy', $station->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus unit station ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data station.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
