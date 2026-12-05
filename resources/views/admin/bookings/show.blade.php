@extends('layouts.app')

@section('title', 'Detail booking')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">DETAIL PEMESANAN</span>
            <h1>{{ $booking->booking_code }}</h1>
            <p>Dibuat pada {{ $booking->created_at->format('d M Y, H:i') }}</p>
        </div>
        <a class="button button-quiet" href="{{ route('admin.bookings.index') }}">← Semua booking</a>
    </div>

    <div class="detail-grid">
        <div class="panel">
            <h2>Informasi sesi</h2>
            <div class="detail-row"><span>Pelanggan</span><strong>{{ $booking->user->name }}</strong></div>
            <div class="detail-row"><span>Station</span><strong>{{ $booking->station->name }} · {{ $booking->station->category->name }}</strong></div>
            <div class="detail-row"><span>Mulai</span><strong>{{ $booking->start_time->format('d M Y, H:i') }}</strong></div>
            <div class="detail-row"><span>Selesai</span><strong>{{ $booking->end_time->format('d M Y, H:i') }}</strong></div>
            <div class="detail-row"><span>Durasi</span><strong>{{ $booking->duration_hours }} jam</strong></div>
            <div class="detail-row"><span>Total</span><strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></div>
            <p>{{ $booking->notes ?: 'Tidak ada catatan.' }}</p>
        </div>

        <div class="panel">
            <h2>Status & pembayaran</h2>
            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="form-stack">
                @csrf
                @method('PUT')
                <label>
                    Ubah status
                    <select name="status">
                        @foreach (['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'playing' => 'Sedang bermain', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                            <option value="{{ $value }}" @selected($booking->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button">Perbarui status</button>
            </form>

            <div class="section-spaced">
                <h2>Bukti pembayaran</h2>
                @if ($booking->payment_proof)
                    <a href="{{ Storage::url($booking->payment_proof) }}" target="_blank">
                        <img class="proof" src="{{ Storage::url($booking->payment_proof) }}" alt="Bukti pembayaran">
                    </a>
                @else
                    <p class="muted">Belum ada bukti pembayaran.</p>
                @endif
            </div>

            @if ($booking->addons->isNotEmpty())
                <div class="section-spaced">
                    <h2>Add-on</h2>
                    @foreach ($booking->addons as $addon)
                        <div class="detail-row">
                            <span>{{ $addon->name }} × {{ $addon->pivot->quantity }}</span>
                            <strong>Rp {{ number_format($addon->pivot->price_at_booking * $addon->pivot->quantity, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" class="section-spaced">
                @csrf
                @method('DELETE')
                <button class="danger-link">Hapus booking</button>
            </form>
        </div>
    </div>
@endsection
