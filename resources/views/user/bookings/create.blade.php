@extends('layouts.app')

@section('title', 'Buat booking')

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">PESAN SESI BERMAIN</span>
            <h1>Buat booking</h1>
            <p>Pilih station, jadwal, dan fasilitas untuk sesi bermainmu.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('user.bookings.store') }}" enctype="multipart/form-data" class="panel">
        @csrf

        <div class="form-grid">
            <label class="wide">
                Station
                <select name="station_id" required>
                    <option value="">Pilih station tersedia</option>
                    @foreach ($stations as $station)
                        <option value="{{ $station->id }}" @selected(old('station_id') == $station->id)>
                            {{ $station->category->name }} · {{ $station->name }} —
                            Rp {{ number_format($station->hourly_rate, 0, ',', '.') }}/jam
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Waktu mulai
                <input
                    type="datetime-local"
                    name="start_time"
                    min="{{ now()->format('Y-m-d\\TH:i') }}"
                    value="{{ old('start_time') }}"
                    required
                >
            </label>

            <label>
                Durasi (jam)
                <input type="number" name="duration_hours" min="1" max="24" value="{{ old('duration_hours', 2) }}" required>
            </label>

            <div class="wide">
                <span class="eyebrow">FASILITAS TAMBAHAN</span>
                @forelse ($addons as $addon)
                    <div class="detail-row">
                        <label class="check">
                            <input
                                type="checkbox"
                                name="addons[]"
                                value="{{ $addon->id }}"
                                @checked(collect(old('addons', []))->contains($addon->id))
                            >
                            {{ $addon->name }}
                            <span class="muted">· Rp {{ number_format($addon->price, 0, ',', '.') }}</span>
                        </label>
                        <input
                            style="max-width: 100px"
                            type="number"
                            name="addon_qty[{{ $addon->id }}]"
                            min="1"
                            max="20"
                            value="{{ old('addon_qty.' . $addon->id, 1) }}"
                            aria-label="Jumlah {{ $addon->name }}"
                        >
                    </div>
                @empty
                    <p class="muted">Belum ada add-on yang tersedia.</p>
                @endforelse
            </div>

            <label>
                Bukti pembayaran
                <input type="file" name="payment_proof" accept="image/png,image/jpeg,image/webp" required>
                <span class="muted">JPG, PNG, atau WEBP · Maksimal 2 MB</span>
            </label>

            <label>
                Catatan <span class="muted">(opsional)</span>
                <textarea name="notes" maxlength="500" placeholder="Permintaan khusus untuk sesi Anda">{{ old('notes') }}</textarea>
            </label>
        </div>

        <div class="panel wide" style="margin-top: 18px">
            <span class="eyebrow">INFORMASI BIAYA</span>
            <p class="muted">
                Tarif station dihitung per jam. Harga add-on tertera pada pilihan masing-masing.
                Total booking dihitung otomatis saat formulir dikirim.
            </p>
        </div>

        <div class="form-actions">
            <button class="button">Kirim booking <span>→</span></button>
            <a class="button button-quiet" href="{{ route('user.bookings.index') }}">Batal</a>
        </div>
    </form>

    @if ($upcomingSchedules->isNotEmpty())
        <div class="panel" style="margin-top: 20px">
            <h2>Jadwal yang sudah terisi</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Station</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($upcomingSchedules as $schedule)
                            <tr>
                                <td>{{ $schedule->station->name }}</td>
                                <td>{{ $schedule->start_time->format('d M Y, H:i') }}</td>
                                <td>{{ $schedule->end_time->format('d M Y, H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
