<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ManageBookingController extends Controller
{
    /**
     * Menampilkan seluruh daftar booking dengan filter status dan pencarian kode/nama user.
     */
    public function index(Request $request): View
    {
        $query = Booking::with(['user', 'station.category', 'addons'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->get();

        // Ringkasan statistik cepat untuk dashboard operasional Admin
        $stats = [
            'pending_count'   => Booking::where('status', 'pending')->count(),
            'playing_count'   => Booking::where('status', 'playing')->count(),
            'confirmed_count' => Booking::where('status', 'confirmed')->count(),
            'total_revenue'   => Booking::whereIn('status', ['confirmed', 'playing', 'completed'])->sum('total_price'),
        ];

        return view('admin.bookings.index', compact('bookings', 'stats'));
    }

    /**
     * Menampilkan detail booking beserta bukti pembayaran & rincian add-ons.
     */
    public function show(Booking $booking): View
    {
        $booking->load(['user', 'station.category', 'addons']);

        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Memperbarui status booking (Approve bayar -> Playing -> Completed / Cancelled).
     */
    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,playing,completed,cancelled'],
        ]);

        $newStatus = $validated['status'];

        // Jika admin ingin mengubah status dari cancelled kembali ke aktif (pending/confirmed/playing),
        // pastikan jadwal tidak sudah terisi oleh booking lain.
        if ($booking->status === 'cancelled' && in_array($newStatus, ['pending', 'confirmed', 'playing'], true)) {
            $isConflict = Booking::where('station_id', $booking->station_id)
                ->where('id', '!=', $booking->id)
                ->whereIn('status', ['pending', 'confirmed', 'playing'])
                ->where('start_time', '<', $booking->end_time)
                ->where('end_time', '>', $booking->start_time)
                ->exists();

            if ($isConflict) {
                return back()->with('error', 'Gagal mengaktifkan kembali: slot jam pada unit ini sudah terisi booking lain.');
            }
        }

        $booking->update([
            'status' => $newStatus,
        ]);

        $statusLabels = [
            'pending'   => 'Menunggu Verifikasi (Pending)',
            'confirmed' => 'Pembayaran Dikonfirmasi (Confirmed)',
            'playing'   => 'Sesi Dimulai (Playing)',
            'completed' => 'Sesi Selesai (Completed)',
            'cancelled' => 'Dibatalkan (Cancelled)',
        ];

        return back()->with('success', "Status booking {$booking->booking_code} diubah menjadi: {$statusLabels[$newStatus]}.");
    }

    /**
     * Menghapus permanen data booking (misal untuk membersihkan data spam/batal).
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        if ($booking->payment_proof && Storage::disk('public')->exists($booking->payment_proof)) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Data booking berhasil dihapus.');
    }
}