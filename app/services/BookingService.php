<?php
// app/Services/BookingService.php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BookingService
{


    public function deleteGoogleEvent($booking)
    {
        set_time_limit(120);
        
        try {
            // Agar booking mein google_event_id nahi hai toh return true (kuch delete nahi karna)
            if (!$booking->google_event_id) {
                Log::info('No Google event ID found for booking #' . $booking->id . ', nothing to delete');
                return true;
            }

            $user = Auth::user();
            
            if (!$user || !$user->google_token) {
                Log::error('User not found or no Google token for deletion');
                return false;
            }

            Log::info('🔵 STEP 1: Deleting Google Calendar event for booking #' . $booking->id);

            // Initialize Google Client
            $client = new Client();
            $client->setClientId(config('services.google.client_id'));
            $client->setClientSecret(config('services.google.client_secret'));
            $client->setRedirectUri(config('services.google.redirect'));
            $client->addScope(Calendar::CALENDAR_EVENTS);
            $client->setAccessType('offline');
            $client->setPrompt('consent');

            // Set access token
            $tokenData = $this->getTokenData($user->google_token);
            
            if (isset($tokenData['access_token'])) {
                $client->setAccessToken($tokenData);

                // Check if token expired and refresh if needed
                if ($client->isAccessTokenExpired()) {
                    Log::info('🔵 STEP 2: Token expired, attempting refresh');
                    
                    if ($user->google_refresh_token) {
                        $newToken = $this->refreshAccessToken($user->google_refresh_token);
                        if ($newToken) {
                            $client->setAccessToken($newToken);
                            $user->google_token = $newToken;
                            $user->save();
                            Log::info('✅ Token refreshed successfully');
                        } else {
                            Log::error('❌ Token refresh failed');
                            return false;
                        }
                    } else {
                        Log::error('❌ Token expired and no refresh token');
                        return false;
                    }
                }
            } else {
                Log::warning('⚠️ No access token found');
                return false;
            }

            // Create Calendar service
            $service = new Calendar($client);

            Log::info('🔵 STEP 3: Deleting event: ' . $booking->google_event_id);

            // Delete the event
            $service->events->delete('primary', $booking->google_event_id);

            Log::info('✅✅✅ SUCCESS: Google Calendar event deleted', [
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'event_id' => $booking->google_event_id
            ]);

            return true;

        } catch (\Google\Service\Exception $e) {
            // Agar event already delete hai (404) to ignore karo
            if ($e->getCode() == 404) {
                Log::warning('⚠️ Event already deleted in Google Calendar', [
                    'booking_id' => $booking->id,
                    'event_id' => $booking->google_event_id
                ]);
                return true;
            }
            
            Log::error('❌❌❌ GOOGLE API ERROR during delete', [
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode()
            ]);
            
            return false;
            
        } catch (\Exception $e) {
            Log::error('❌❌❌ GENERAL ERROR during delete', [
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
                'error_message' => $e->getMessage()
            ]);
            
            return false;
        }
    }
    
    public function createGoogleEvent($booking)
    {
        set_time_limit(120);
        
        try {
            $user = Auth::user();
            
            Log::info('🔵 STEP 1: User check', [
                'user_id' => $user->id ?? null,
                'user_exists' => !is_null($user)
            ]);

            if (!$user) {
                Log::error('❌ User not found');
                return false;
            }

            Log::info('🔵 STEP 2: Google token check', [
                'has_google_token' => !is_null($user->google_token),
                'token_type' => gettype($user->google_token)
            ]);

            if (!$user->google_token) {
                Log::warning('⚠️ No Google token found for user');
                return false;
            }

            Log::info('🔵 STEP 3: Initializing Google Client');
            
            $client = new Client();
            $client->setClientId(config('services.google.client_id'));
            $client->setClientSecret(config('services.google.client_secret'));
            $client->setRedirectUri(config('services.google.redirect'));
            $client->addScope(Calendar::CALENDAR_EVENTS);
            $client->setAccessType('offline');
            $client->setPrompt('consent');

            Log::info('🔵 STEP 4: Processing token');
            
            $tokenData = $this->getTokenData($user->google_token);
            
            Log::info('Token data processed', [
                'has_access_token' => isset($tokenData['access_token']),
                'has_refresh_token' => isset($tokenData['refresh_token'])
            ]);

            if (isset($tokenData['access_token'])) {
                $client->setAccessToken($tokenData);

                if ($client->isAccessTokenExpired()) {
                    Log::info('🔵 STEP 5: Token expired, attempting refresh');
                    
                    if ($user->google_refresh_token) {
                        $newToken = $this->refreshAccessToken($user->google_refresh_token);
                        if ($newToken) {
                            $client->setAccessToken($newToken);
                            $user->google_token = $newToken;
                            $user->save();
                            Log::info('✅ Token refreshed successfully');
                        } else {
                            Log::error('❌ Token refresh failed');
                            return false;
                        }
                    } else {
                        Log::error('❌ Token expired and no refresh token');
                        return false;
                    }
                } else {
                    Log::info('✅ Token is valid');
                }
            } else {
                Log::warning('⚠️ No access token found');
                return false;
            }

            Log::info('🔵 STEP 6: Creating Calendar service');
            $service = new Calendar($client);

            $date = $booking->date;
            if ($booking->date instanceof \Carbon\Carbon) {
                $date = $booking->date->format('Y-m-d');
            } elseif (is_string($booking->date)) {
                $date = date('Y-m-d', strtotime($booking->date));
            }

            Log::info('🔵 STEP 7: Preparing event data', [
                'summary' => 'Trip Booking: ' . $booking->origin . ' to ' . $booking->destination,
                'date' => $date
            ]);

            $start = new EventDateTime();
            $start->setDate($date);
            
            $end = new EventDateTime();
            $end->setDate($date);

            $event = new Event();
            $event->setSummary('Trip Booking: ' . $booking->origin . ' to ' . $booking->destination);
            $event->setDescription(sprintf(
                "🚗 TRIP DETAILS\n" .
                "━━━━━━━━━━━━━━━\n" .
                "From: %s\n" .
                "To: %s\n" .
                "Date: %s\n" .
                "Type: %s\n" .
                "Passenger: %s\n" .
                "Email: %s\n" .
                "━━━━━━━━━━━━━━━\n" .
                "Booked via Travel App",
                $booking->origin,
                $booking->destination,
                $date,
                $booking->triptype,
                $booking->name ?? $user->name,
                $booking->email ?? $user->email
            ));
            $event->setStart($start);
            $event->setEnd($end);
            
            $event->setColorId('5');
            
            $reminders = new \Google\Service\Calendar\EventReminders();
            $reminders->setUseDefault(false);
            $reminderOverrides = [];
            
            $reminder1 = new \Google\Service\Calendar\EventReminder();
            $reminder1->setMethod('email');
            $reminder1->setMinutes('1440');
            
            $reminder2 = new \Google\Service\Calendar\EventReminder();
            $reminder2->setMethod('popup');
            $reminder2->setMinutes('120');
            
            $reminderOverrides[] = $reminder1;
            $reminderOverrides[] = $reminder2;
            $reminders->setOverrides($reminderOverrides);
            $event->setReminders($reminders);

            Log::info('🔵 STEP 8: Inserting event to Google Calendar');
            
            $createdEvent = $service->events->insert('primary', $event);

            Log::info('✅✅✅ SUCCESS: Google Calendar event created', [
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'event_id' => $createdEvent->id,
                'html_link' => $createdEvent->htmlLink ?? 'N/A'
            ]);

            return $createdEvent;

        } catch (\Google\Service\Exception $e) {
            Log::error('❌❌❌ GOOGLE API ERROR', [
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
                'error_message' => $e->getMessage(),
                'error_body' => $e->getBody() ?? 'No body',
                'error_code' => $e->getCode()
            ]);
            
            if ($e->getErrors()) {
                Log::error('Google API Errors:', $e->getErrors());
            }
            
            return false;
            
        } catch (\Exception $e) {
            Log::error('❌❌❌ GENERAL ERROR', [
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine()
            ]);
            
            return false;
        }
    }
    public function updateGoogleEvent($booking)
    {
        set_time_limit(120);
        
        try {
            // Agar booking mein google_event_id nahi hai toh return false
            if (!$booking->google_event_id) {
                Log::info('No Google event ID found for booking #' . $booking->id);
                return false;
            }

            $user = Auth::user();
            
            if (!$user || !$user->google_token) {
                Log::error('User not found or no Google token');
                return false;
            }

            Log::info('🔵 STEP 1: Updating Google Calendar event for booking #' . $booking->id);

            // Initialize Google Client
            $client = new Client();
            $client->setClientId(config('services.google.client_id'));
            $client->setClientSecret(config('services.google.client_secret'));
            $client->setRedirectUri(config('services.google.redirect'));
            $client->addScope(Calendar::CALENDAR_EVENTS);
            $client->setAccessType('offline');
            $client->setPrompt('consent');

            // Set access token
            $tokenData = $this->getTokenData($user->google_token);
            
            if (isset($tokenData['access_token'])) {
                $client->setAccessToken($tokenData);

                // Check if token expired and refresh if needed
                if ($client->isAccessTokenExpired()) {
                    Log::info('🔵 STEP 2: Token expired, attempting refresh');
                    
                    if ($user->google_refresh_token) {
                        $newToken = $this->refreshAccessToken($user->google_refresh_token);
                        if ($newToken) {
                            $client->setAccessToken($newToken);
                            $user->google_token = $newToken;
                            $user->save();
                            Log::info('✅ Token refreshed successfully');
                        } else {
                            Log::error('❌ Token refresh failed');
                            return false;
                        }
                    } else {
                        Log::error('❌ Token expired and no refresh token');
                        return false;
                    }
                }
            } else {
                Log::warning('⚠️ No access token found');
                return false;
            }

            // Create Calendar service
            $service = new Calendar($client);

            // Format date
            $date = $booking->date;
            if ($booking->date instanceof \Carbon\Carbon) {
                $date = $booking->date->format('Y-m-d');
            } elseif (is_string($booking->date)) {
                $date = date('Y-m-d', strtotime($booking->date));
            }

            Log::info('🔵 STEP 3: Fetching existing event: ' . $booking->google_event_id);

            // Get existing event
            $existingEvent = $service->events->get('primary', $booking->google_event_id);

            // Update event details
            $existingEvent->setSummary('Trip Booking: ' . $booking->origin . ' to ' . $booking->destination);
            $existingEvent->setDescription(sprintf(
                "🚗 TRIP DETAILS\n" .
                "━━━━━━━━━━━━━━━\n" .
                "From: %s\n" .
                "To: %s\n" .
                "Date: %s\n" .
                "Type: %s\n" .
                "Status: %s\n" .
                "Passenger: %s\n" .
                "Email: %s\n" .
                "━━━━━━━━━━━━━━━\n" .
                "Booked via Travel App",
                $booking->origin,
                $booking->destination,
                $date,
                $booking->triptype,
                $booking->status,
                $booking->name ?? $user->name,
                $booking->email ?? $user->email
            ));

            // Update start and end dates
            $start = new EventDateTime();
            $start->setDate($date);
            
            $end = new EventDateTime();
            $end->setDate($date);
            
            $existingEvent->setStart($start);
            $existingEvent->setEnd($end);
            
            // Color based on status
            // 5 = Yellow (default), 2 = Green (confirmed), 4 = Red (cancelled)
            if ($booking->status == 'confirmed') {
                $existingEvent->setColorId('2'); // Green
            } elseif ($booking->status == 'cancelled') {
                $existingEvent->setColorId('4'); // Red
            } else {
                $existingEvent->setColorId('5'); // Yellow (pending)
            }

            Log::info('🔵 STEP 4: Updating event in Google Calendar');

            // Update the event
            $updatedEvent = $service->events->update('primary', $booking->google_event_id, $existingEvent);

            Log::info('✅✅✅ SUCCESS: Google Calendar event updated', [
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'event_id' => $updatedEvent->id
            ]);

            return $updatedEvent;

        } catch (\Google\Service\Exception $e) {
            Log::error('❌❌❌ GOOGLE API ERROR during update', [
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode()
            ]);
            
            return false;
            
        } catch (\Exception $e) {
            Log::error('❌❌❌ GENERAL ERROR during update', [
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
                'error_message' => $e->getMessage()
            ]);
            
            return false;
        }
    }

    private function getTokenData($token)
    {
        if (is_array($token)) {
            return $token;
        }
        
        if (is_string($token)) {
            $decoded = json_decode($token, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
            return ['access_token' => $token];
        }
        
        return [];
    }

    private function refreshAccessToken($refreshToken)
    {
        try {
            $client = new Client();
            $client->setClientId(config('services.google.client_id'));
            $client->setClientSecret(config('services.google.client_secret'));
            
            $client->refreshToken($refreshToken);
            $newToken = $client->getAccessToken();
            
            Log::info('Token refreshed successfully');
            
            return $newToken;
            
        } catch (\Exception $e) {
            Log::error('Token refresh failed', [
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
}