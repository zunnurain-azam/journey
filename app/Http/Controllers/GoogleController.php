<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->redirectUrl(config('services.google_calendar.redirect')) // ✅ use config here
            ->scopes([
                'https://www.googleapis.com/auth/calendar',
                'https://www.googleapis.com/auth/calendar.events',
                'https://www.googleapis.com/auth/userinfo.email',
                'https://www.googleapis.com/auth/userinfo.profile',
                'openid'
            ])
            ->with(['access_type' => 'offline', 'prompt' => 'consent'])
            ->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->redirectUrl(config('services.google_calendar.redirect')) // ✅ same as above
                ->user();

            $user = Auth::user();
            if (!$user) {
                return redirect()->route('login')->with('error', 'Please login first.');
            }

            $user->google_token = [
                'access_token' => $googleUser->token,
                'refresh_token' => $googleUser->refreshToken,
                'expires_in' => $googleUser->expiresIn,
                'created' => time(),
            ];
            $user->google_refresh_token = $googleUser->refreshToken;
            $user->save();

            return redirect()->back()->with('success', 'Google Calendar Connected Successfully!');
        } catch (\Exception $e) {
            Log::error('Google Calendar: Connection failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Failed to connect Google Calendar: ' . $e->getMessage());
        }
    }
}