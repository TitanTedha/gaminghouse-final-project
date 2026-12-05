@extends('layouts.app')

@section('title', 'Tambah Station — Admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Tambah Unit Station Baru</div>
            <div class="card-body">
                <form action="{{ route('admin.stations.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kategori Layanan</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama / Kode Unit</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Contoh: VIP-PS5-03 atau PC-PRO-05" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Spesifikasi Perangkat</label>
                        <textarea name="specifications" rows="3" class="form-control" placeholder="Contoh: RTX 4070 Ti, RAM 32GB, Monitor 240Hz">{{ old('specifications') }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tarif Sewa per Jam (Rp)</label>
                            <input type="number" name="hourly_rate" value="{{ old('hourly_rate') }}" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status Unit</label>
                            <select name="status" class="form-select" required>
                                <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Available (Tersedia)</option>
                                <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Maintenance (Perawatan)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Unit (Opsional, Max 2MB)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.stations.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Station</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
