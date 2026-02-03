<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index() {
        $bookings = Booking::with('service')
                ->where('user_id', auth()->id())
                ->orderBy('date')
                ->orderBy('time')
                ->get();
        
        return view('bookings.index', compact('bookings'));
    }
    // store metódus: új foglalás létrehozása
    public function store(Request $request)
    {
        // Validáció
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required'],
        ]);

        $exists = Booking::where('service_id', $validated['service_id'])
                ->where('date',$validated['date'])
                ->where('time',$validated['time'])
                ->exists();
        
        if ($exists) {
            return back()
            ->withErrors(['time' => 'This time slot is already booked.'])
            ->withInput();
        }
        
        // Foglalás létrehozása
        Booking::create([
            'user_id' => auth()->id(),
            'service_id' => $validated['service_id'],
            'date' => $validated['date'],
            'time' => $validated['time'],
        ]);

        // Redirect vissza (pl. dashboard vagy előző oldal)
        return redirect()
                ->route('services.index')
                ->with('success', 'Booking created successfully!');
    }
    
    public function destroy(Booking $booking) {
        abort_if($booking->user_id!== auth()->id(),403);
        
        $booking->delete();
        
        return redirect()
                ->route('booking.index')
                ->with('succes','Booking cancelled.');
    }
}
