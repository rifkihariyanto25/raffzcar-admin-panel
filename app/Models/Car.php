<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_mobil',
        'tipe_mobil',
        'year',
        'harga_per_hari',
        'description',
        'status',
        'foto_mobil',
        'jumlah_unit',
    ];
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
