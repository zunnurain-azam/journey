<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\BookingService;
use Illuminate\Support\Facades\Log; 
use Carbon\Carbon; 

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function store(Request $request)
    {
        set_time_limit(120);
        
        try {
            $validated = $request->validate([
                'date' => 'required|date|after_or_equal:today',
                'triptype' => 'required|in:National,International',
                'origin' => 'required|string|max:100',
                'destination' => 'required|string|max:100|different:origin',
            ]);

            $user = Auth::user();
            
            if (!$user) {
                return redirect()->back()->with('error', '🔒 Please login to book a trip.');
            }
            
            $bookingData = [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'date' => Carbon::parse($validated['date'])->format('Y-m-d'),
                'triptype' => $validated['triptype'],
                'origin' => $validated['origin'],
                'destination' => $validated['destination'],
                'status' => 'pending'  // ✅ ALWAYS pending, regardless of Google Calendar
            ];

            $booking = Booking::create($bookingData);

            // ✅ Calendar sirf save ke baad try karo, but status pending hi rahega
            if ($user->google_token) {
                try {
                    // Try to create Google Calendar event but DON'T change status
                    $event = $this->bookingService->createGoogleEvent($booking);
                    
                    if ($event && isset($event->id)) {
                        // Sirf google_event_id save karo, status pending hi rahega
                        $booking->google_event_id = $event->id;
                        $booking->save();  // status change nahi hoga
                        
                        $message = '
                            <div class="font-bold text-lg mb-2">🎉 Trip Booked Successfully!</div>
                            <div class="mb-2">Your trip from <span class="font-semibold">' . $booking->origin . '</span> to <span class="font-semibold">' . $booking->destination . '</span> has been saved.</div>
                            <div class="mb-2 text-yellow-200">⏳ Status: <span class="font-semibold">Pending Approval</span></div>
                            <div class="mb-3">📅 Event added to your Google Calendar (will be confirmed after admin approval).</div>
                        ';
                        
                        if (isset($event->htmlLink)) {
                            $message .= '
                                <a href="' . $event->htmlLink . '" target="_blank" 
                                   class="inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                    📆 View in Google Calendar
                                </a>
                            ';
                        }
                        
                        return redirect()->back()->with('success', $message);
                    }
                    
                } catch (\Exception $e) {
                    Log::error('Calendar error: ' . $e->getMessage());
                    
                    // Calendar fail hua to bhi booking pending hi rahegi
                    $message = '
                        <div class="font-bold text-lg mb-2">✅ Booking Saved</div>
                        <div class="mb-2">Your trip has been saved in our system with <span class="font-semibold">Pending</span> status.</div>
                        <div class="mb-2 text-yellow-200">⏳ Waiting for admin confirmation.</div>
                        <div class="text-sm">Calendar sync failed, but your booking is safe.</div>
                    ';
                    
                    return redirect()->back()->with('warning', $message);
                }
            } else {
                // No Google Calendar - simple pending message
                $message = '
                    <div class="font-bold text-lg mb-2">✅ Booking Saved!</div>
                    <div class="mb-3">Your trip from <span class="font-semibold">' . $booking->origin . '</span> to <span class="font-semibold">' . $booking->destination . '</span> has been saved with <span class="font-semibold text-yellow-200">Pending</span> status.</div>
                    <div class="mb-3">⏳ Admin will confirm your booking soon.</div>
                    <div class="mb-3">📅 Want to add this to your Google Calendar?</div>
                    <a href="' . route('google.redirect') . '" 
                       class="inline-block bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        🔗 Connect Google Calendar
                    </a>
                ';
                
                return redirect()->back()->with('info', $message);
            }

            return redirect()->back()->with('success', '✅ Booking created successfully with Pending status!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
                
        } catch (\Exception $e) {
            Log::error('Booking failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', '❌ Failed to create booking: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function getCities(Request $request)
    {
        try {
            $country = $request->query('country');
            $excludeCountry = $request->query('exclude_country');
            
            $query = DB::table('places')->select('city', 'country')->distinct();
            
            if ($country) {
                $query->where('country', $country);
            }
            
            if ($excludeCountry) {
                $query->where('country', '!=', $excludeCountry);
            }
            
            $cities = $query->pluck('city')->toArray();
            
            return response()->json([
                'cities' => $cities,
                'count' => count($cities)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}