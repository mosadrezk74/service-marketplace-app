<?php

namespace App\Services;

use App\Http\Resources\UserResource;
use App\Models\User;
use App\Repositories\UserDeviceRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
class AuthService
{
    public function __construct(
        private UserRepository $users,
        private UserDeviceRepository $devices,
        private OtpService $otp,
        private FirebaseService $firebase
    ) {}

    public function register(array $validatedData): User
    {
        $user = $this->users->create([
            'role' => 'user',
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'password' => Hash::make($validatedData['password']),
        ]);

        if (! empty($validatedData['device_id'])) {
            $this->devices->updateOrCreateByDeviceId($validatedData['device_id'], [
                'user_id' => $user->id,
                'fcm_token' => $validatedData['fcm_token'] ?? null,
                'platform' => $validatedData['platform'] ?? null,
            ]);
        }

        $otp = $this->otp->generateCode();
        $this->otp->cacheCode('email_otp_', $user->email, $otp);
        $this->otp->sendCodeByEmail($user->email, $otp);

        return $user;
    }

    public function verifyEmailOtp(string $email, string $otp): array
    {
        if (! $this->otp->validateCode('email_otp_', $email, $otp)) {
            return ['ok' => false, 'message' => __('messages.invalid_otp')];
        }

        $user = $this->users->findByEmail($email);
        if (! $user) {
            return ['ok' => false, 'message' => __('messages.invalid_otp')];
        }

        $this->users->setVerifiedEmail($user, true);
        $this->users->setLastActive($user, now());
        $this->otp->forgetCode('email_otp_', $email);

        $token = $user->createToken('user-token')->plainTextToken;

        return ['ok' => true, 'user' => $user, 'token' => $token];
    }

    public function login(array $validatedData): array
    {
        $login = $validatedData['login'];
        $user = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? $this->users->findByEmail($login)
            : $this->users->findByPhone($login);

        if (! $user || ! Hash::check($validatedData['password'], $user->password)) {
            return ['ok' => false, 'message' => __('messages.invalid_credentials')];
        }
        if (! $user->is_verified_email) {
            return ['ok' => false, 'message' => __('messages.email_not_verified')];
        }

        $token = $user->createToken('user-token')->plainTextToken;

        if (! empty($validatedData['device_id'])) {
            $this->devices->updateOrCreateByDeviceId($validatedData['device_id'], [
                'user_id' => $user->id,
                'fcm_token' => $validatedData['fcm_token'] ?? null,
                'platform' => $validatedData['platform'] ?? null,
            ]);
        }

        return ['ok' => true, 'user' => $user, 'token' => $token];
    }

    public function logout(?\Laravel\Sanctum\PersonalAccessToken $token): void
    {
        if ($token) {
            $token->delete();
        }
    }

    public function forgotPassword(string $email): void
    {
        $otp = $this->otp->generateCode();
        $this->otp->cacheCode('reset_otp_', $email, $otp);
        $this->otp->sendCodeByEmail($email, $otp);
    }

    public function verifyResetOtp(string $email, string $otp): bool
    {
        return $this->otp->validateCode('reset_otp_', $email, $otp);
    }

    public function resetPasswordWithVerifiedOtp(string $email, string $otp, string $newPassword): array
    {
        if (!$this->otp->validateCode('reset_otp_', $email, $otp)) {
            return ['ok' => false, 'message' => 'الكود غير صحيح أو منتهي الصلاحية'];
        }

        $user = $this->users->findByEmail($email);
        if (!$user) {
            return ['ok' => false, 'message' => 'المستخدم غير موجود'];
        }

        $this->users->update($user, ['password' => Hash::make($newPassword)]);
        $this->otp->forgetCode('reset_otp_', $email);

        return ['ok' => true];
    }

    public function sendOtpToEmail(string $email): void
    {
        $otp = $this->otp->generateCode();
        $this->otp->cacheCode('email_otp_', $email, $otp);
        $this->otp->sendCodeByEmail($email, $otp);
    }

    public function socialRegister(array $validatedData): array
    {
        $firebaseUser = $this->firebase->verifyUid($validatedData['uid']);
        if (! $firebaseUser) {
            return ['ok' => false, 'message' => __('messages.uid_failed')];
        }

        $existingUser = $this->users->findByFirebaseUid($firebaseUser['uid']);
        if ($existingUser) {
            return ['ok' => false, 'message' => __('messages.user_found')];
        }

        $phone = ltrim($validatedData['phone'], '0');
        $fullPhone = ($validatedData['country_code'] ?? '').$phone;

        $existingPhoneUser = $this->users->findByPhone($fullPhone);
        if ($existingPhoneUser) {
            return ['ok' => false, 'message' => __('messages.phone_used')];
        }

        if (! empty($firebaseUser['email'])) {
            $existingEmailUser = $this->users->findByEmail($firebaseUser['email']);
            if ($existingEmailUser) {
                return ['ok' => false, 'message' => __('messages.email_used')];
            }
        }

        $user = $this->users->create([
            'firebase_uid' => $firebaseUser['uid'],
            'email' => $firebaseUser['email'] ?? null,
            'first_name' => $firebaseUser['display_name'] ?? 'User',
            'last_name' => '',
            'img' => $firebaseUser['photo_url'] ?? null,
            'password' => null,
            'role' => 'user',
            'phone' => $fullPhone,
            'is_verified_email' => $firebaseUser['email_verified'] ?? true,
        ]);

        $this->users->setLastActive($user, now());

        if (! empty($validatedData['device_id'])) {
            $this->devices->updateOrCreateByDeviceId($validatedData['device_id'], [
                'user_id' => $user->id,
                'fcm_token' => $validatedData['fcm_token'] ?? null,
                'platform' => $validatedData['platform'] ?? null,
            ]);
        }

        $token = $user->createToken('user-token')->plainTextToken;

        return ['ok' => true, 'user' => $user, 'token' => $token];
    }

    public function socialLogin(array $validatedData): array
    {
        $firebaseUser = $this->firebase->verifyUid($validatedData['uid']);
        if (! $firebaseUser) {
            return ['ok' => false, 'message' => __('messages.invalid_credentials')];
        }

        $user = $this->users->findByFirebaseUid($firebaseUser['uid']);
        if (! $user) {
            return ['ok' => false, 'message' => __('messages.invalid_credentials')];
        }

        $this->users->setLastActive($user, now());

        if (! empty($validatedData['device_id'])) {
            $this->devices->updateOrCreateByDeviceId($validatedData['device_id'], [
                'user_id' => $user->id,
                'fcm_token' => $validatedData['fcm_token'] ?? null,
                'platform' => $validatedData['platform'] ?? null,
            ]);
        }

        $token = $user->createToken('user-token')->plainTextToken;

        return ['ok' => true, 'user' => $user, 'token' => $token];
    }
    public function registerAsGuest(array $data): array
    {
        try {
            $uniqueId = Str::random(8);
            $uniquePhone = '9666'.rand(10000000, 99999999);
            $user = $this->users->create([
                'first_name' => $uniqueId,
                'last_name' => $uniqueId,
                'email' => 'guest_'.$uniqueId.'@temp.local',
                'phone' => $uniquePhone,
                'device_token' => $data['device_token'] ?? null,
                'role' => 'guest',
                'lang' => $data['lang'] ?? 'ar',
                'last_login_at' => now(),
            ]);
            $token = $user->createToken('guest-token')->plainTextToken;

            return [
                'token' => $token,
                'user' => new UserResource($user),
            ];

        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return ['message' => 'Guest registration failed'];
        }
    }
}
