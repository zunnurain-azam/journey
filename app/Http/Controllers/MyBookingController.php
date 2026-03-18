<?php
// app/Http/Controllers/MyBookingController.php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\BookingService;

class MyBookingController extends Controller
{
    protected $bookingService;

     public function __construct(BookingService $bookingService = null)
    {
        if ($bookingService === null) {
            $this->bookingService = new BookingService();
        } else {
            $this->bookingService = $bookingService;
        }
    }

    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to view your bookings.');
        }
        
        $bookings = Booking::where('email', $user->email)
                          ->orderBy('created_at', 'desc')
                          ->paginate(10);
        
        return view('my-bookings', compact('bookings'));
    }
    
    // ✅ UPDATE METHOD - Form submit se data aayega
    public function update(Request $request, $id)
{
    $user = Auth::user();
    
    $booking = Booking::where('email', $user->email)
                     ->where('id', $id)
                     ->firstOrFail();
    
    if ($booking->status != 'pending') {
        return redirect()->route('my.bookings')
            ->with('error', 'Only pending bookings can be updated!');
    }
    
    $validated = $request->validate([
        'date' => 'required|date|after_or_equal:today',
        'triptype' => 'required|in:National,International',
        'origin' => 'required|string|max:100',
        'destination' => 'required|string|max:100|different:origin',
    ]);
    
    $booking->update($validated);

    // ✅ GOOGLE CALENDAR UPDATE - Directly create service instance
    if ($user->google_token && $booking->google_event_id) {
        try {
            // ✅ Directly instantiate BookingService
            $bookingService = new \App\Services\BookingService();
            $updatedEvent = $bookingService->updateGoogleEvent($booking);
            
            if ($updatedEvent) {
                Log::info("✅ User updated calendar event for booking #{$booking->id}");
                
                return redirect()->route('my.bookings')
                    ->with('success', 'Booking updated successfully! Changes reflected in Google Calendar.');
            }
            
        } catch (\Exception $e) {
            Log::error("❌ Calendar update failed for user: " . $e->getMessage());
            
            return redirect()->route('my.bookings')
                ->with('warning', 'Booking updated but Google Calendar sync failed. Admin will check.');
        }
    }
    
    return redirect()->route('my.bookings')
                     ->with('success', 'Booking updated successfully!');
}
    
     public function destroy($id)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }
        
        // Find booking
        $booking = Booking::where('email', $user->email)
                         ->where('id', $id)
                         ->firstOrFail();
        
        // Sirf pending bookings delete ho sakti hain
        if ($booking->status != 'pending') {
            return redirect()->route('my.bookings')
                ->with('error', 'Only pending bookings can be deleted!');
        }

        Log::info("🗑️ User #{$user->id} deleting booking #{$booking->id}");

        // ✅ GOOGLE CALENDAR DELETE - Agar event exist karta hai
        if ($user->google_token && $booking->google_event_id) {
            try {
                $deleted = $this->bookingService->deleteGoogleEvent($booking);
                
                if ($deleted) {
                    Log::info("✅ Google Calendar event deleted for booking #{$booking->id}");
                } else {
                    Log::warning("⚠️ Failed to delete Google Calendar event for booking #{$booking->id}");
                }
                
            } catch (\Exception $e) {
                Log::error("❌ Calendar delete failed: " . $e->getMessage());
                // Continue with booking deletion even if calendar fails
            }
        }

        // Booking delete karo
        $booking->delete();

        Log::info("✅ Booking #{$booking->id} deleted successfully by user #{$user->id}");

        return redirect()->route('my.bookings')
                         ->with('success', 'Booking deleted successfully' . 
                                ($user->google_token ? ' and removed from Google Calendar!' : '!'));
    }

    
    // Optional: Show single booking
    public function show($id)
    {
        $user = Auth::user();
        
        $booking = Booking::where('email', $user->email)
                         ->where('id', $id)
                         ->firstOrFail();
        
        return view('booking-details', compact('booking'));
    }
}