<?php

use App\Models\ShortLink;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/s/{code}', function ($code) {
    $link = ShortLink::where('code', $code)->firstOrFail();

    return redirect()->away($link->original_url);
});

Route::get('/generate-token/{id}', function ($id) {
    $user = User::find($id);

    if (! $user) {
        return response()->json([
            'status' => 'error',
            'message' => 'User not found',
        ], 404);
    }

    $token = $user->createToken('User Access Token')->plainTextToken;

    return response()->json([
        'status' => 'success',
        'token' => $token,
    ]);
});

Route::get('/test-notification/{user_id}', function ($user_id) {
    $result = app(\App\Services\NotificationService::class)->sendTestNotificationToUser($user_id);

    return response()->json([
        'status' => 'Notification sent attempt',
        'result' => $result,
        'user_id' => $user_id,
    ]);
});
