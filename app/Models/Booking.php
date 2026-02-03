<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // Ha a tábla neve megegyezik a Laravel konvencióval (bookings), ezt nem kell
    // protected $table = 'bookings';

    // Mass assignable mezők
    protected $fillable = [
        'user_id',
        'service_id',
        'date',
        'time',
    ];

    // Relációk (opcionális, de jó gyakorlat)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
