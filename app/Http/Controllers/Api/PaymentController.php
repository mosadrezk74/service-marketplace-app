<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use App\Models\PaidService;
use App\Models\SubscriptionService;
use App\Models\Payment;
use App\Models\UserPayment;
use App\Services\PaymobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function pay(Request $request, PaymobService $paymob)
    {
        Log::info('🚀 Starting pay() method', ['request' => $request->all()]);

        $request->validate([
            'service_type' => 'required|in:service,paid_service,subscription_service',
            'service_id'   => 'required|integer',
        ]);

        Log::info('✅ Validation passed');

        $serviceClass = match ($request->service_type) {
            'service' => Service::class,
            'paid_service' => PaidService::class,
            'subscription_service' => SubscriptionService::class,
        };

        Log::info('🔍 Determined service class', ['serviceClass' => $serviceClass]);

        $service = $serviceClass::findOrFail($request->service_id);

        Log::info('📦 Service fetched', ['service_id' => $service->id]);

        $payment = Payment::create([
            'user_id' => auth()->id(),
            'serviceable_id' => $service->id,
            'serviceable_type' => $serviceClass,
            'amount' => $service->price ?? 0,
            'status' => 'pending',
        ]);

        Log::info('💾 Payment record created', ['payment_id' => $payment->id]);

        $billingData = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
        ];

        $callbackUrl = route('paymob.callback');
        Log::info('🔗 Callback URL generated', ['callback_url' => $callbackUrl]);

        $redirectUrl = $paymob->initiatePayment($payment, [
            'billing_data' => $billingData,
            'callback_url' => $callbackUrl,
        ]);

        Log::info('🧭 Payment initiated', ['redirect_url' => $redirectUrl]);
        Log::info('✅ pay() method completed successfully');

        return api_success([
            'redirectUrl' => $redirectUrl,
        ]);
    }

    public function paymobCallback(Request $request, PaymobService $paymob)
    {
        Log::info('📩 Paymob Callback Received', $request->all());
        Log::info('🔐 Validating HMAC');

        if (!$paymob->validateHMAC($request->all())) {
            Log::warning('❌ Invalid Paymob HMAC', $request->all());
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transaction = $paymob->processTransaction($request->all());
        Log::info('💳 Processed Transaction Data', $transaction);

        $merchantOrderId = $transaction['merchant_order_id']
            ?? ($request->input('obj.order.merchant_order_id') ?? $request->input('merchant_order_id'));

        $payment = Payment::where('merchant_order_id', $merchantOrderId)->first();

        if (!$payment) {
            Log::error('⚠️ Payment not found', ['merchant_order_id' => $merchantOrderId]);
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $status = $transaction['success'] ? 'paid' : 'failed';

        $payment->update([
            'status' => $status,
            'transaction_id' => $transaction['id'] ?? null,
            'order_id' => $transaction['order'] ?? null,
            'response' => $transaction,
        ]);

        Log::info('✅ Payment status updated', [
            'merchant_order_id' => $merchantOrderId,
            'status' => $status
        ]);

        if ($transaction['success']) {
            $payment->serviceable?->update(['status' => 'paid']);

            UserPayment::create([
                'user_id' => $payment->user_id,
                'serviceable_id' => $payment->serviceable_id,
                'serviceable_type' => $payment->serviceable_type,
                'payment_id' => $payment->id,
                'amount' => $payment->amount,
                'status' => 'received',
            ]);


            $order = Order::where('serviceable_id', $payment->serviceable_id)
                ->where('serviceable_type', $payment->serviceable_type)
                ->where('user_id', $payment->user_id)
                ->first();

            $order->update(['status' => 'completed']);
        }

        return response()->json([
            'message' => $transaction['success'] ? 'Payment successful' : 'Payment failed',
            'status' => $status,
        ]);
    }
}
