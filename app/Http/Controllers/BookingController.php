<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'pickup_location' => 'required',
            'return_location' => 'required',
            'nama_lengkap' => 'required|string',
            'whatsapp' => 'required|string',
            'email' => 'required|email',
            'driver_option' => 'required|in:yes,no',
            'ktp_image' => 'nullable|image|max:2048',
            'sim_image' => 'nullable|image|max:2048',
            'special_notes' => 'nullable|string',
        ]);

        $start = Carbon::parse($request->start_date)->startOfDay();
        $end = Carbon::parse($request->end_date)->startOfDay();

        // Kunci baris mobil agar dua pesanan bersamaan tidak melebihi jumlah unit
        $booking = DB::transaction(function () use ($request, $start, $end) {
            $car = Car::lockForUpdate()->find($request->car_id);

            if (!$car || !$car->status) {
                return null;
            }

            $booked = $car->bookings()
                ->where('status', '!=', 'cancelled')
                ->whereDate('start_date', '<=', $end)
                ->whereDate('end_date', '>=', $start)
                ->count();

            if ($booked >= $car->jumlah_unit) {
                return null;
            }

            $ktp = $request->file('ktp_image')?->store('ktp', 'local');
            $sim = $request->file('sim_image')?->store('sim', 'local');

            return Booking::create([
                'user_id' => auth()->id(),
                'car_id' => $car->id,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'pickup_location' => $request->pickup_location,
                'return_location' => $request->return_location,
                'nama_lengkap' => $request->nama_lengkap,
                'whatsapp' => $request->whatsapp,
                'email' => $request->email,
                'driver_option' => $request->driver_option,
                'ktp_image' => $ktp,
                'sim_image' => $sim,
                // Harga dihitung di server, hari ambil dan hari kembali ikut dihitung
                'total_price' => ((int) $start->diffInDays($end) + 1) * $car->harga_per_hari,
                'special_notes' => $request->special_notes,
                'status' => 'pending',
            ]);
        });

        if (!$booking) {
            return response()->json(['error' => 'Mobil tidak tersedia pada tanggal tersebut'], 400);
        }

        return response()->json([
            'message' => 'Booking berhasil',
            'data' => $booking->makeHidden(['ktp_image', 'sim_image'])
        ]);
    }

    public function userBookings()
    {
        $bookings = Booking::with('car')->where('user_id', auth()->id())->get();
        return response()->json($bookings->makeHidden(['ktp_image', 'sim_image']));
    }

    public function cancel(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 404);

        if ($booking->status !== 'pending') {
            return response()->json(['error' => 'Pesanan ini tidak bisa dibatalkan'], 400);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Pesanan dibatalkan', 'data' => $booking->makeHidden(['ktp_image', 'sim_image'])]);
    }
}
