@extends('layouts.app')

@section('title', 'Edit Station — Admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Edit Station: {{ $station->name }}</div>
            <div class="card-body">
                <form action="{{ route('admin.stations.update', $station->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Kategori Layanan</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $station->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama / Kode Unit</label>
                        <input type="text" name="name" value="{{ old('name', $station->name) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Spesifikasi Perangkat</label>
                        <textarea name="specifications" rows="3" class="form-control">{{ old('specifications', $station->specifications) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tarif Sewa per Jam (Rp)</label>
                            <input type="number" name="hourly_rate" value="{{ old('hourly_rate', $station->hourly_rate) }}" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status Unit</label>
                            <select name="status" class="form-select" required>
                                <option value="available" {{ old('status', $station->status) === 'available' ? 'selected' : '' }}>Available</option>
                                <option value="maintenance" {{ old('status', $station->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ganti Foto Unit (Opsional)</label>
                        @if($station->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $station->image) }}" alt="Preview" class="rounded" style="max-height: 100px;">
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.stations.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Perbarui Station</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
