@extends('layouts.app')

@section('title', $booking->booking_code)

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">TIKET BOOKING</span>
            <h1>{{ $booking->booking_code }}</h1>
            <p>Dibuat {{ $booking->created_at->format('d M Y, H:i') }}</p>
        </div>
        <a class="button button-quiet" href="{{ route('user.bookings.index') }}">← Booking saya</a>
    </div>

    <div class="detail-grid">
        <div class="panel">
            <h2>Rincian sesi</h2>
            <div class="detail-row"><span>Station</span><strong>{{ $booking->station->name }} · {{ $booking->station->category->name }}</strong></div>
            <div class="detail-row"><span>Waktu mulai</span><strong>{{ $booking->start_time->format('d M Y, H:i') }}</strong></div>
            <div class="detail-row"><span>Waktu selesai</span><strong>{{ $booking->end_time->format('d M Y, H:i') }}</strong></div>
            <div class="detail-row"><span>Durasi</span><strong>{{ $booking->duration_hours }} jam</strong></div>
            <div class="detail-row"><span>Total pembayaran</span><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></div>
            <div class="detail-row">
                <span>Status</span>
                <span class="badge {{ in_array($booking->status, ['confirmed', 'completed']) ? 'badge-success' : ($booking->status === 'pending' ? 'badge-warning' : '') }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>
            <p>{{ $booking->notes ?: 'Tidak ada catatan.' }}</p>

            @if ($booking->addons->isNotEmpty())
                <h2>Add-on pilihan</h2>
                @foreach ($booking->addons as $addon)
                    <div class="detail-row">
                        <span>{{ $addon->name }} × {{ $addon->pivot->quantity }}</span>
                        <strong>Rp {{ number_format($addon->pivot->price_at_booking * $addon->pivot->quantity, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="panel">
            <h2>Bukti pembayaran</h2>
            @if ($booking->payment_proof)
                <a href="{{ Storage::url($booking->payment_proof) }}" target="_blank">
                    <img class="proof" src="{{ Storage::url($booking->payment_proof) }}" alt="Bukti pembayaran">
                </a>
            @else
                <p class="muted">Bukti belum tersedia.</p>
            @endif

            @if ($booking->status === 'pending')
                <form method="POST" action="{{ route('user.bookings.cancel', $booking) }}" class="section-spaced">
                    @csrf
                    @method('PATCH')
                    <button class="danger-link">Batalkan booking</button>
                </form>
            @endif
        </div>
    </div>
@endsection
