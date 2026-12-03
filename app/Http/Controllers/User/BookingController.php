<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Station;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar riwayat booking milik user yang sedang login.
     */
    public function index(): View
    {
        $bookings = Booking::with(['station.category', 'addons'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.bookings.index', compact('bookings'));
    }

    /**
     * Menampilkan katalog kategori, station tersedia, dan form booking.
     */
    public function create(Request $request): View
    {
        $categories = Category::where('is_active', true)->get();

        $stationsQuery = Station::with('category')
            ->where('status', 'available')
            ->whereHas('category', fn ($q) => $q->where('is_active', true));

        if ($request->filled('category_id')) {
            $stationsQuery->where('category_id', $request->category_id);
        }

        $stations = $stationsQuery->get();
        $addons = Addon::where('is_active', true)->get();

        // Kirim jadwal aktif hari ini/mendatang agar user bisa melihat jam yang sudah terisi
        $upcomingSchedules = Booking::with('station')
            ->whereIn('status', ['pending', 'confirmed', 'playing'])
            ->where('end_time', '>=', now())
            ->orderBy('start_time')
            ->get();

        return view('user.bookings.create', compact(
            'categories',
            'stations',
            'addons',
            'upcomingSchedules'
        ));
    }

    /**
     * Memvalidasi anti-bentrok jadwal, menghitung total biaya + add-ons, & menyimpan booking.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'station_id'    => ['required', 'exists:stations,id'],
            'start_time'    => ['required', 'date', 'after_or_equal:now'],
            'duration_hours'=> ['required', 'integer', 'min:1', 'max:24'],
            'addons'        => ['nullable', 'array'],
            'addons.*'      => ['exists:addons,id'],
            'addon_qty'     => ['nullable', 'array'],
            'addon_qty.*'   => ['integer', 'min:1', 'max:20'],
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ], [
            'start_time.after_or_equal' => 'Waktu mulai booking tidak boleh di masa lalu.',
            'payment_proof.required'    => 'Bukti pembayaran wajib diunggah untuk memproses booking.',
        ]);

        $station = Station::findOrFail($validated['station_id']);

        if ($station->status !== 'available') {
            return back()
                ->withErrors(['station_id' => 'Maaf, unit station ini sedang dalam perawatan (maintenance).'])
                ->withInput();
        }

        $startTime = Carbon::parse($validated['start_time']);
        $duration  = (int) $validated['duration_hours'];
        $endTime   = $startTime->copy()->addHours($duration);

        // =====================================================================
        // VALIDASI ANTI-BENTROK JADWAL (OVERLAPPING CHECK)
        // Dua rentang waktu [A, B] dan [C, D] bentrok jika: A < D dan B > C
        // =====================================================================
        $isConflict = Booking::where('station_id', $station->id)
            ->whereIn('status', ['pending', 'confirmed', 'playing'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();

        if ($isConflict) {
            return back()
                ->withErrors([
                    'start_time' => "Unit {$station->name} sudah dibooking pada rentang jam tersebut. Silakan pilih jam atau unit lain.",
                ])
                ->withInput();
        }

        // Hitung biaya dasar sewa station
        $basePrice = $station->hourly_rate * $duration;
        $addonsTotal = 0;
        $pivotData = [];

        // Hitung total biaya add-ons yang dicentang user
        if (!empty($validated['addons'])) {
            $selectedAddons = Addon::whereIn('id', $validated['addons'])
                ->where('is_active', true)
                ->get();

            foreach ($selectedAddons as $addon) {
                $qty = max(1, (int) ($validated['addon_qty'][$addon->id] ?? 1));
                $subtotal = $addon->price * $qty;
                $addonsTotal += $subtotal;

                $pivotData[$addon->id] = [
                    'quantity'         => $qty,
                    'price_at_booking' => $addon->price,
                ];
            }
        }

        $grandTotal = $basePrice + $addonsTotal;

        // Simpan file bukti pembayaran & transaksi ke database secara atomik
        DB::transaction(function () use ($request, $validated, $station, $startTime, $endTime, $duration, $grandTotal, $pivotData) {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

            $booking = Booking::create([
                'booking_code'   => 'GH-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'user_id'        => Auth::id(),
                'station_id'     => $station->id,
                'start_time'     => $startTime,
                'end_time'       => $endTime,
                'duration_hours' => $duration,
                'total_price'    => $grandTotal,
                'payment_proof'  => $proofPath,
                'notes'          => $validated['notes'] ?? null,
                'status'         => 'pending',
            ]);

            if (!empty($pivotData)) {
                $booking->addons()->attach($pivotData);
            }
        });

        return redirect()->route('user.bookings.index')
            ->with('success', 'Booking berhasil dibuat! Menunggu verifikasi pembayaran oleh Admin.');
    }

    /**
     * Menampilkan detail tiket / rincian booking milik user.
     */
    public function show(Booking $booking): View
    {
        // Pastikan user hanya bisa melihat booking miliknya sendiri
        abort_if($booking->user_id !== Auth::id(), 403);

        $booking->load(['station.category', 'addons']);

        return view('user.bookings.show', compact('booking'));
    }

    /**
     * Membatalkan booking jika statusnya masih pending.
     */
    public function cancel(Booking $booking): RedirectResponse
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking yang sudah dikonfirmasi atau sedang berjalan tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('user.bookings.index')
            ->with('success', 'Pesanan booking berhasil dibatalkan.');
    }
}