<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'pickup_location' => 'required',
            'return_location' => 'required',
            'nama_lengkap' => 'required|string',
            'whatsapp' => 'required|string',
            'email' => 'required|email',
            'driver_option' => 'required|in:yes,no',
            'ktp_image' => 'nullable|image',
            'sim_image' => 'nullable|image',
            'total_price' => 'required|numeric',
            'special_notes' => 'nullable|string',
        ]);

        $car = Car::find($request->car_id);

        if (!$car || !$car->status) {
            return response()->json(['error' => 'Mobil tidak tersedia'], 400);
        }

        // Simpan file jika ada
        $ktpPath = $request->file('ktp_image') ? $request->file('ktp_image')->store('ktp', 'public') : null;
        $simPath = $request->file('sim_image') ? $request->file('sim_image')->store('sim', 'public') : null;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'car_id' => $car->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'pickup_location' => $request->pickup_location,
            'return_location' => $request->return_location,
            'nama_lengkap' => $request->nama_lengkap,
            'whatsapp' => $request->whatsapp,
            'email' => $request->email,
            'driver_option' => $request->driver_option,
            'ktp_image' => $ktpPath,
            'sim_image' => $simPath,
            'total_price' => $request->total_price,
            'special_notes' => $request->special_notes,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Booking berhasil',
            'data' => $booking
        ]);
    }

    public function userBookings()
    {
        $bookings = Booking::with('car')->where('user_id', auth()->id())->get();
        return response()->json($bookings);
    }
}
