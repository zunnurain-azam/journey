<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\AdminHeroController;
use App\Http\Controllers\BookingController;           // PUBLIC BookingController
use App\Http\Controllers\Admin\BookingController as AdminBookingController;  // ADMIN BookingController
use App\Http\Controllers\Admin\PlaceController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\MyBookingController;  // ✅ CORRECT
use App\Http\Controllers\GoogleAuthController; // ✅ NEW for Google Login
use Illuminate\Http\Request; // ✅ ADD THIS
use Illuminate\Support\Facades\Auth; // ✅ ADD THIS

Route::get('/my-bookings', [MyBookingController::class, 'index'])->name('my.bookings')->middleware('auth');
Route::get('/my-bookings/{id}', [MyBookingController::class, 'show'])->name('my.booking.details')->middleware('auth');
Route::put('/my-bookings/{id}', [MyBookingController::class, 'update'])->name('my.booking.update')->middleware('auth');  // ✅ PUT for update
Route::post('/my-bookings/{id}/cancel', [MyBookingController::class, 'cancel'])->name('my.booking.cancel')->middleware('auth');

// ❌ REMOVED - Edit route (ab modal use kar rahe hain, isliye iski zaroorat nahi)
// Route::get('/my-bookings/{id}/edit', [MyBookingController::class, 'edit'])->name('my.booking.edit')->middleware('auth');

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blogs', [UserController::class, 'blogs'])->name('blogs');
Route::get('/fullpost/{id}', [UserController::class, 'showFullPost'])->name('fullpost');
Route::get('/trip', [TripController::class, 'index'])->name('trip');

// Cities API route - PUBLIC
Route::get('/bookings/cities', [BookingController::class, 'getCities'])->name('bookings.cities');

// Booking store route - PUBLIC
Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
// web.php mein add karo (optional - agar users delete kar sakte hain)
Route::delete('/my-bookings/{id}', [MyBookingController::class, 'destroy'])->name('my.booking.destroy')->middleware('auth');

// Debug routes
Route::get('/debug/token/{userId}', function($userId) {
    $user = App\Models\User::find($userId);
    
    if (!$user) {
        return 'User not found';
    }
    
    $data = [
        'user_id' => $user->id,
        'name' => $user->name,
        'has_google_token' => !is_null($user->google_token),
        'google_token_type' => gettype($user->google_token),
        'has_refresh_token' => !is_null($user->google_refresh_token),
    ];
    
    if ($user->google_token) {
        if (is_string($user->google_token)) {
            $data['token_string_preview'] = substr($user->google_token, 0, 100) . '...';
            $data['is_valid_json'] = !is_null(json_decode($user->google_token, true));
        } elseif (is_array($user->google_token)) {
            $data['token_array_keys'] = array_keys($user->google_token);
            $data['has_access_token'] = isset($user->google_token['access_token']);
            $data['has_refresh_token'] = isset($user->google_token['refresh_token']);
        }
    }
    
    return response()->json($data);
});

Route::get('/test-calendar/{bookingId}', function($bookingId) {
    $booking = App\Models\Booking::find($bookingId);
    $service = new App\Services\BookingService();
    
    Auth::loginUsingId($booking->user_id);
    
    $result = $service->createGoogleEvent($booking);
    
    if ($result) {
        return "✅ Event created: " . $result->id;
    } else {
        return "❌ Failed - Check logs";
    }
});

// Authenticated user dashboard
Route::get('/dashboard', [UserController::class, 'home'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Post routes
    Route::get('/posts', [AdminController::class, 'allpost'])->name('admin.posts.index');
    Route::get('/posts/create', [AdminController::class, 'addpost'])->name('admin.posts.create');
    Route::post('/posts', [AdminController::class, 'createpost'])->name('admin.posts.store');
    Route::get('/posts/{post}/edit', [AdminController::class, 'edit'])->name('admin.posts.edit');
    Route::put('/posts/{post}', [AdminController::class, 'update'])->name('admin.posts.update');
    Route::delete('/posts/{post}', [AdminController::class, 'destroy'])->name('admin.posts.destroy');
    
    // Hero routes
    Route::get('/home', [AdminHeroController::class, 'index'])->name('admin.home.index');
    Route::get('/home/create', [AdminHeroController::class, 'create'])->name('admin.home.create');
    Route::post('/home', [AdminHeroController::class, 'store'])->name('admin.home.store');
    Route::get('/home/{heroCard}/edit', [AdminHeroController::class, 'edit'])->name('admin.home.edit');
    Route::put('/home/{heroCard}', [AdminHeroController::class, 'update'])->name('admin.home.update');
    Route::delete('/home/{heroCard}', [AdminHeroController::class, 'destroy'])->name('admin.home.destroy');

    // Destination routes
    Route::get('/destinations', [DestinationController::class, 'index'])->name('admin.destination.index');
    Route::get('/destinations/create', [DestinationController::class, 'create'])->name('admin.destination.create');
    Route::post('/destinations', [DestinationController::class, 'store'])->name('admin.destination.store');
    Route::get('/destinations/{destination}/edit', [DestinationController::class, 'edit'])->name('admin.destination.edit');
    Route::put('/destinations/{destination}', [DestinationController::class, 'update'])->name('admin.destination.update');
    Route::delete('/destinations/{destination}', [DestinationController::class, 'destroy'])->name('admin.destination.destroy');

    // Legacy routes
    Route::get('/allpost', [AdminController::class, 'allpost'])->name('admin.allpost');
    Route::get('/addpost', [AdminController::class, 'addpost'])->name('admin.addpost');
    Route::post('/addpost', [AdminController::class, 'createpost'])->name('admin.createpost');
    
    // Destination route
    Route::get('/destination', [AdminController::class, 'destination'])->name('destination');

    // Admin Booking routes - using AdminBookingController
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('admin.booking.index');
    Route::get('/bookings/create', [AdminBookingController::class, 'create'])->name('admin.booking.create');
    Route::post('/bookings', [AdminBookingController::class, 'store'])->name('admin.booking.store');
    Route::get('/bookings/{booking}/edit', [AdminBookingController::class, 'edit'])->name('admin.booking.edit');
    Route::put('/bookings/{booking}', [AdminBookingController::class, 'update'])->name('admin.booking.update');
    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('admin.booking.destroy');

    // Places routes
    Route::get('/places', [PlaceController::class, 'index'])->name('admin.place.index');
    Route::get('/places/create', [PlaceController::class, 'create'])->name('admin.place.create');
    Route::post('/places', [PlaceController::class, 'store'])->name('admin.place.store');
    Route::get('/places/{place}/edit', [PlaceController::class, 'edit'])->name('admin.place.edit');
    Route::put('/places/{place}', [PlaceController::class, 'update'])->name('admin.place.update');
    Route::delete('/places/{place}', [PlaceController::class, 'destroy'])->name('admin.place.destroy');
});

// Authenticated profile routes
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Google Calendar
    Route::get('/connect/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/connect/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

    // ✅ Complete Profile
    Route::get('/complete-profile', function () {
        return view('auth.complete-profile');
    })->name('profile.complete');

    Route::post('/complete-profile', function (Request $request) {
        $request->validate([
            'country' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $user->country = $request->country;
        $user->save();

        return redirect('/')->with('success', 'Profile completed!');
    });

});
 
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

require __DIR__.'/auth.php';