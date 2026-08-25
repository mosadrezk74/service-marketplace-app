<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Auth;
use Kreait\Firebase\Factory;

class FirebaseService
{
    private Auth $auth;

    public function __construct()
    {
        try {
            $credentialsPath = storage_path('app/firebase/shop-5aee8-firebase-adminsdk.json');

            if (! file_exists($credentialsPath)) {
                Log::error('Firebase credentials file not found at: '.$credentialsPath);
                throw new \Exception('Firebase credentials file not found');
            }

            $this->auth = (new Factory)
                ->withServiceAccount($credentialsPath)
                ->createAuth();

            Log::info('Firebase Auth initialized successfully');
        } catch (\Exception $e) {
            Log::error('Firebase Auth initialization failed: '.$e->getMessage());
            throw $e;
        }
    }

    /**
     * Verify Firebase UID and get user data
     *
     * @return array|null Returns user data or null if invalid
     */
    public function verifyUid(string $uid): ?array
    {
        try {
            Log::info('Verifying Firebase UID: '.$uid);

            $firebaseUser = $this->auth->getUser($uid);

            Log::info('Firebase User retrieved successfully', [
                'uid' => $firebaseUser->uid,
                'email' => $firebaseUser->email,
                'displayName' => $firebaseUser->displayName,
            ]);

            return [
                'uid' => $firebaseUser->uid,
                'email' => $firebaseUser->email,
                'display_name' => $firebaseUser->displayName,
                'photo_url' => $firebaseUser->photoUrl,
                'email_verified' => $firebaseUser->emailVerified,
            ];
        } catch (\Exception $e) {
            Log::error('Error verifying Firebase UID: '.$e->getMessage(), [
                'uid' => $uid,
                'exception' => get_class($e),
            ]);

            return null;
        }
    }
}
