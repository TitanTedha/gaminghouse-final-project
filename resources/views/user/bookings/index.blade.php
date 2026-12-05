@extends('layouts.app')

@section('title', 'Booking saya')
@section('eyebrow', 'AKUN PELANGGAN')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">RIWAYAT PESANAN</span>
            <h1>Booking saya</h1>
            <p>Lihat jadwal bermain dan status pemesananmu.</p>
        </div>
        <a class="button" href="{{ route('user.bookings.create') }}">＋ Buat booking</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Station</th>
                    <th>Jadwal bermain</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td><strong>{{ $booking->booking_code }}</strong></td>
                        <td>{{ $booking->station->name }}</td>
                        <td>{{ $booking->start_time->format('d M Y, H:i') }}</td>
                        <td>{{ $booking->duration_hours }} jam</td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ in_array($booking->status, ['confirmed', 'completed']) ? 'badge-success' : ($booking->status === 'pending' ? 'badge-warning' : '') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a class="text-link" href="{{ route('user.bookings.show', $booking) }}">Detail</a>
                                @if ($booking->status === 'pending')
                                    <form class="inline-form" method="POST" action="{{ route('user.bookings.cancel', $booking) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="danger-link">Batalkan</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state">Belum ada booking. Pilih station dan jadwal untuk mulai bermain.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
