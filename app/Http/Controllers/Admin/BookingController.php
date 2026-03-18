<?php
// app/Http/Controllers/Admin/BookingController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        $bookings = Booking::latest()->get();
        return view('admin.bookings.allbooking', compact('bookings'));
    }

    public function create()
    {
        return view('admin.bookings.add_booking');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'date' => 'required|date',
            'triptype' => 'required|in:National,International',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
        ]);

        $validated['status'] = 'pending'; // Default pending
        
        Booking::create($validated);

        return redirect()->route('admin.booking.index')
                         ->with('status', 'Booking created successfully!');
    }

    public function edit(Booking $booking)
    {
        return view('admin.bookings.updatebooking', compact('booking'));
    }

   public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'date' => 'required|date',
            'triptype' => 'required|in:National,International',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'status' => 'required|in:pending,confirmed,cancelled'
        ]);

        $oldStatus = $booking->status;
        $oldData = [
            'date' => $booking->date,
            'origin' => $booking->origin,
            'destination' => $booking->destination,
            'triptype' => $booking->triptype
        ];
        
        // Update booking
        $booking->update($validated);

        // ✅ GOOGLE CALENDAR UPDATE LOGIC
        $user = $booking->user;
        
        if ($user && $user->google_token && $booking->google_event_id) {
            try {
                // Login as user to update calendar
                Auth::loginUsingId($user->id);
                
                // Update the event
                $updatedEvent = $this->bookingService->updateGoogleEvent($booking);
                
                Auth::logout(); // Logout admin
                
                if ($updatedEvent) {
                    Log::info("✅ Calendar event updated for booking #{$booking->id}");
                    
                    return redirect()->route('admin.booking.index')
                        ->with('status', 'Booking updated and Google Calendar event synced!');
                } else {
                    Log::warning("⚠️ Calendar event update failed for booking #{$booking->id}");
                    
                    return redirect()->route('admin.booking.index')
                        ->with('warning', 'Booking updated but Google Calendar sync failed. Check logs.');
                }
                
            } catch (\Exception $e) {
                Auth::logout();
                Log::error("❌ Calendar update error: " . $e->getMessage());
                
                return redirect()->route('admin.booking.index')
                    ->with('warning', 'Booking updated but Google Calendar sync failed.');
            }
        } 
        // Agar event exist nahi karta but status confirmed hai toh create karo
        elseif ($user && $user->google_token && !$booking->google_event_id && $booking->status == 'confirmed') {
            try {
                Auth::loginUsingId($user->id);
                
                $event = $this->bookingService->createGoogleEvent($booking);
                
                Auth::logout();
                
                if ($event && isset($event->id)) {
                    $booking->google_event_id = $event->id;
                    $booking->save();
                    
                    return redirect()->route('admin.booking.index')
                        ->with('status', 'Booking confirmed and Google Calendar event created!');
                }
                
            } catch (\Exception $e) {
                Auth::logout();
                Log::error("❌ Calendar creation error: " . $e->getMessage());
            }
        }

        return redirect()->route('admin.booking.index')
                         ->with('status', 'Booking updated successfully!');
    }

   public function destroy(Booking $booking)
    {
        $user = $booking->user; // Booking ka user lo
        
        // ✅ GOOGLE CALENDAR DELETE - Agar event exist karta hai
        if ($user && $user->google_token && $booking->google_event_id) {
            try {
                // Login as user to delete calendar event
                Auth::loginUsingId($user->id);
                
                // Delete the event
                $deleted = $this->bookingService->deleteGoogleEvent($booking);
                
                Auth::logout(); // Logout admin
                
                if ($deleted) {
                    Log::info("✅ Calendar event deleted for booking #{$booking->id}");
                } else {
                    Log::warning("⚠️ Calendar event deletion failed for booking #{$booking->id}");
                }
                
            } catch (\Exception $e) {
                Auth::logout();
                Log::error("❌ Calendar delete error: " . $e->getMessage());
            }
        }

        // Booking delete karo
        $booking->delete();

        return redirect()->route('admin.booking.index')
                         ->with('status', 'Booking deleted successfully' . 
                                ($user && $user->google_token ? ' and removed from Google Calendar!' : '!'));
    }
}