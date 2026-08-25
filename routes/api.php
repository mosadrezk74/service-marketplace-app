<?php

use App\Http\Controllers\Api\AppSettingController;
use App\Http\Controllers\Api\ContactUsController;
use App\Http\Controllers\Api\CustomerServiceController;
use App\Http\Controllers\Api\FAQController;
use App\Http\Controllers\Api\NoteController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PrivateOrderController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\UserPaymentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::post('register' , [AuthController::class , 'register']);
Route::post('verify-otp' , [AuthController::class , 'verifyEmailOtp']);
Route::post('login' , [AuthController::class , 'login']);
Route::post('send-otp' , [AuthController::class , 'sendOtp']);
Route::post('social-register', [AuthController::class, 'socialRegister']);
Route::post('social-login', [AuthController::class, 'socialLogin']);
Route::post('register-as-guest', [AuthController::class, 'registerAsGuest']);

Route::prefix('password')->group(function () {
    Route::post('forgot-password', [AuthController::class, 'sendResetOtp']);
    Route::post('verify-otp', [AuthController::class, 'verifyResetOtp']);
    Route::post('reset', [AuthController::class, 'resetPassword']);
});
Route::middleware('auth:sanctum')->group(function () {

    #auth
    Route::post('profile' , [ProfileController::class , 'updateProfile']);
    Route::get('profile', [ProfileController::class , 'index']);
    Route::post('logout', [AuthController::class , 'logout']);

    #services
    Route::get('/packages', [PackageController::class, 'index']);
    Route::get('/services', [ServiceController::class, 'index']);

    Route::get('/search', [ServiceController::class, 'search']);

    #private order
    Route::post('private-order' , [PrivateOrderController::class , 'store']);

    #payment
    Route::post('/payment/pay', [PaymentController::class, 'pay']);

    #customer-services
    Route::post('/customer-service/send-message', [CustomerServiceController::class, 'sendMessage']);
    Route::get('/customer-service/get-chat', [CustomerServiceController::class, 'getUserMessages']);


    #App Settings
    Route::post('/change-is-notify-value', [AppSettingController::class, 'toggleIsNotify']);
    Route::get('/frequently-asked-question', [FAQController::class, 'index']);

    #contact us
    Route::post('contact-us', [ContactUsController::class , 'send']);

    #note
    Route::post('send-note', [NoteController::class , 'store']);

    #User Payment
    Route::get('user-payments', [UserPaymentController::class , 'index']);

    #orders
    Route::get('orders' , [OrderController::class , 'index']);
    Route::post('book-service', [OrderController::class, 'store']);

    #notifications
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('notifications/send-test', [NotificationController::class, 'sendTest']);
    Route::post('notifications/{id}/read', [NotificationController::class, 'markAsRead']);

});

Route::any('/payment/callback', [PaymentController::class, 'paymobCallback'])->name('paymob.callback');
