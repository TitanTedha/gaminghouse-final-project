@extends('layouts.app')

@section('title', 'Detail Station — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Detail Unit: {{ $station->name }}</h4>
    <a href="{{ route('admin.stations.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <p class="mb-1"><strong>Kategori:</strong> {{ $station->category->name }}</p>
        <p class="mb-1"><strong>Tarif / Jam:</strong> Rp {{ number_format($station->hourly_rate, 0, ',', '.') }}</p>
        <p class="mb-1"><strong>Status:</strong> {{ ucfirst($station->status) }}</p>
        <p class="mb-0"><strong>Spesifikasi:</strong> {{ $station->specifications ?? '-' }}</p>
    </div>
</div>

<h5 class="fw-bold mb-2">Riwayat Booking Unit Ini</h5>
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Booking</th>
                    <th>Pelanggan</th>
                    <th>Waktu Mulai</th>
                    <th>Durasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($station->bookings as $booking)
                    <tr>
                        <td class="fw-semibold">{{ $booking->booking_code }}</td>
                        <td>{{ $booking->user->name }}</td>
                        <td>{{ $booking->start_time->format('d M Y, H:i') }}</td>
                        <td>{{ $booking->duration_hours }} Jam</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $booking->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-3">Belum ada riwayat booking pada unit ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
