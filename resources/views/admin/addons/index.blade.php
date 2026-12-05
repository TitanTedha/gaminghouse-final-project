@extends('layouts.app')

@section('title', 'Manajemen Add-ons — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Add-ons & Fasilitas Tambahan</h4>
    <a href="{{ route('admin.addons.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Add-on
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nama Add-on</th>
                    <th>Deskripsi</th>
                    <th>Harga Satuan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($addons as $addon)
                    <tr>
                        <td class="fw-semibold">{{ $addon->name }}</td>
                        <td class="small text-muted">{{ $addon->description ?? '-' }}</td>
                        <td class="fw-semibold">Rp {{ number_format($addon->price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $addon->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $addon->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.addons.edit', $addon->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.addons.destroy', $addon->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus add-on ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data add-on.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
