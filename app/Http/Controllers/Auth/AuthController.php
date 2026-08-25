<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\OtpRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\SendOtpCodeRequest;
use App\Http\Requests\Auth\SocialLoginRequest;
use App\Http\Requests\Auth\SocialRegisterRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\VerifyResetOtpRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function register(RegisterRequest $request)
    {
        $validatedData = $request->validated();

        $user = $this->authService->register($validatedData);

        return api_success([
            'user' => new UserResource($user),
        ], __('messages.otp_sent'));
    }

    public function verifyEmailOtp(OtpRequest $request)
    {
        $validated = $request->validated();

        $result = $this->authService->verifyEmailOtp($validated['email'], $validated['otp']);
        if (! $result['ok']) {
            return api_error($result['message']);
        }

        return api_success([
            'token' => $result['token'],
            'user' => new UserResource($result['user']),
        ], __('messages.register_success'));
    }

    public function login(LoginRequest $request)
    {
        $validatedData = $request->validated();

        $result = $this->authService->login($validatedData);
        if (! $result['ok']) {
            return api_error($result['message']);
        }

        return api_success([
            'token' => $result['token'],
            'user' => new UserResource($result['user']),
        ], __('messages.login_success'));
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        $this->authService->logout($token);

        return api_success();
    }


    public function sendResetOtp(ForgotPasswordRequest $request)
    {
        $this->authService->forgotPassword($request->email);
        return api_success();
    }


    public function verifyResetOtp(VerifyResetOtpRequest $request)
    {
        $isValid = $this->authService->verifyResetOtp($request->email, $request->otp);

        if (!$isValid) {
            return api_error('الكود غير صحيح أو منتهي الصلاحية');
        }

        return api_success();
    }


    public function resetPassword(ResetPasswordRequest $request)
    {
        $result = $this->authService->resetPasswordWithVerifiedOtp(
            $request->email,
            $request->otp,
            $request->password
        );

        if (!$result['ok']) {
            return api_error($result['message']);
        }

        return api_success();
    }

    public function sendOtp(SendOtpCodeRequest $request)
    {
        $data = $request->validated();
        $this->authService->sendOtpToEmail($data['email']);

        return api_success();
    }

    public function socialRegister(SocialRegisterRequest $request)
    {
        $validatedData = $request->validated();

        $result = $this->authService->socialRegister($validatedData);
        if (! $result['ok']) {
            return api_error($result['message']);
        }

        return api_success([
            'token' => $result['token'],
            'user' => new UserResource($result['user']),
        ], __('messages.register_success'));
    }

    public function socialLogin(SocialLoginRequest $request)
    {
        $validatedData = $request->validated();

        $result = $this->authService->socialLogin($validatedData);
        if (! $result['ok']) {
            return api_error($result['message']);
        }

        return api_success([
            'token' => $result['token'],
            'user' => new UserResource($result['user']),
        ], __('messages.login_success'));
    }

    public function registerAsGuest(Request $request)
    {
        $result = $this->authService->registerAsGuest($request->all());

        return api_success([
            'token' => $result['token'],
            'user' => new UserResource($result['user']),
        ]);

    }
}
