<?php

use App\Models\Booking;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Foto KTP dan SIM disimpan privat, hanya admin yang sedang masuk panel yang boleh membukanya
Route::get('/dokumen/{booking}/{jenis}', function (Booking $booking, string $jenis) {
    abort_unless(auth()->user()?->role === 'admin', 403);

    $path = $booking->{"{$jenis}_image"};
    abort_unless($path && Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->response($path, null, ['Cache-Control' => 'private, no-store']);
})->whereIn('jenis', ['ktp', 'sim'])->name('dokumen');
