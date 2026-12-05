@extends('layouts.app')

@section('title', 'Booking')
@section('eyebrow', 'OPERASIONAL')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">PEMESANAN</span>
            <h1>Booking pelanggan</h1>
            <p>Pantau pembayaran dan sesi bermain.</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat"><span>Menunggu verifikasi</span><strong>{{ $stats['pending_count'] }}</strong></div>
        <div class="stat"><span>Dikonfirmasi</span><strong>{{ $stats['confirmed_count'] }}</strong></div>
        <div class="stat"><span>Sedang bermain</span><strong>{{ $stats['playing_count'] }}</strong></div>
        <div class="stat">
            <span>Total pendapatan</span>
            <strong style="font-size: 17px">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</strong>
        </div>
    </div>

    <form class="filter-row" method="GET">
        <input name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama pelanggan">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (['pending', 'confirmed', 'playing', 'completed', 'cancelled'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button class="button button-quiet">Cari</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode booking</th>
                    <th>Pelanggan</th>
                    <th>Station</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td><strong>{{ $booking->booking_code }}</strong></td>
                        <td>{{ $booking->user->name }}</td>
                        <td>{{ $booking->station->name }}</td>
                        <td>{{ $booking->start_time->format('d M Y, H:i') }}</td>
                        <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ in_array($booking->status, ['confirmed', 'completed']) ? 'badge-success' : ($booking->status === 'pending' ? 'badge-warning' : '') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a class="text-link" href="{{ route('admin.bookings.show', $booking) }}">Detail</a>
                                <form class="inline-form" method="POST" action="{{ route('admin.bookings.update', $booking) }}">
                                    @csrf
                                    @method('PUT')
                                    <label class="sr-only" for="status-{{ $booking->id }}">Ubah status booking</label>
                                    <select id="status-{{ $booking->id }}" name="status" aria-label="Ubah status">
                                        @foreach (['pending' => 'Menunggu', 'confirmed' => 'Konfirmasi', 'playing' => 'Bermain', 'completed' => 'Selesai', 'cancelled' => 'Batalkan'] as $value => $label)
                                            <option value="{{ $value }}" @selected($booking->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button class="button button-small">Simpan</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state">Belum ada data booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
