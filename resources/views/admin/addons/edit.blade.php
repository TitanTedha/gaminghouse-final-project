@extends('layouts.app')

@section('title', 'Edit Add-on — Admin')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Edit Add-on: {{ $addon->name }}</div>
            <div class="card-body">
                <form action="{{ route('admin.addons.update', $addon->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Add-on / Paket</label>
                        <input type="text" name="name" value="{{ old('name', $addon->name) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="2" class="form-control">{{ old('description', $addon->description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $addon->price) }}" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $addon->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Tersedia untuk dipesan</label>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.addons.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Perbarui Add-on</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
