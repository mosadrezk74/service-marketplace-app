<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Uuid;

class PaymobService
{
    protected $mode;
    protected $apiKey;
    protected $integrationId;
    protected $iframeId;
    protected $hmacSecret;
    protected $baseUrl;
    protected $secretKey;
    protected $publicKey;

    public function __construct()
    {
        $this->mode = env('PAYMOB_STATUS', 'live');
        $this->apiKey = env('PAYMOB_API_KEY');
        $this->integrationId = env('PAYMOB_INTEGRATION_ID');
        $this->iframeId = env('PAYMOB_IFRAME_ID');
        $this->hmacSecret = env('PAYMOB_HMAC_SECRET');
        $this->baseUrl = rtrim(env('PAYMOB_BASE_URL') ?: 'https://ksa.accept.paymob.com/api', '/');
        $this->secretKey = env('PAYMOB_SECRET_KEY');
        $this->publicKey = env('PAYMOB_PUBLIC_KEY');

        $requiredKeys = [
            'baseUrl' => 'PAYMOB_BASE_URL',
            'apiKey' => 'PAYMOB_API_KEY',
            'integrationId' => 'PAYMOB_INTEGRATION_ID',
            'iframeId' => 'PAYMOB_IFRAME_ID',
            'hmacSecret' => 'PAYMOB_HMAC_SECRET',
            'secretKey' => 'PAYMOB_SECRET_KEY',
            'publicKey' => 'PAYMOB_PUBLIC_KEY',
        ];

        foreach ($requiredKeys as $property => $envKey) {
            if (empty($this->$property)) {
                Log::error("❌ Paymob Config Error: Missing {$envKey}");
                throw new \Exception("Paymob configuration is incomplete: Missing {$envKey}");
            }
        }
    }

    public function getAuthToken()
    {
        $response = Http::post($this->baseUrl . '/auth/tokens', ['api_key' => $this->apiKey]);

        if ($response->failed()) {
            throw new \Exception('Auth failed: ' . $response->body());
        }

        $token = $response->json('token');
        if (!$token) {
            throw new \Exception('No auth token returned');
        }

        return $token;
    }

    public function createOrder($amount, $merchantOrderId, $item = null)
    {
        $token = $this->getAuthToken();

        $items = $item ? [[
            'name' => $item['name'] ?? 'Item',
            'amount_cents' => (int)($amount * 100),
            'description' => $item['description'] ?? 'Default Item',
            'quantity' => 1,
        ]] : [];

        $payload = [
            'auth_token' => $token,
            'amount_cents' => (int)($amount * 100),
            'currency' => 'EGP',
            'delivery_needed' => false,
            'merchant_order_id' => (string)$merchantOrderId,
            'items' => $items,
        ];

        $response = Http::post($this->baseUrl . '/ecommerce/orders', $payload);

        if ($response->failed()) {
            throw new \Exception('Order creation failed: ' . $response->body());
        }

        return $response->json();
    }

    public function getPaymentToken($orderId, $amount, $billingData, $callbackUrl)
    {
        $token = $this->getAuthToken();

        $payload = [
            'auth_token' => $token,
            'amount_cents' => (int)($amount * 100),
            'expiration' => 3600,
            'order_id' => (string)$orderId,
            'billing_data' => [
                'first_name' => $billingData['first_name'] ?? 'NA',
                'last_name' => $billingData['last_name'] ?? 'NA',
                'email' => $billingData['email'] ?? 'NA',
                'phone_number' => $billingData['phone_number'] ?? 'NA',
                'apartment' => 'NA',
                'floor' => 'NA',
                'street' => 'NA',
                'building' => 'NA',
                'city' => 'NA',
                'country' => 'EG',
                'state' => 'NA',
                'postal_code' => 'NA',
            ],
            'currency' => 'EGP',
            'integration_id' => $this->integrationId,
            'callback_url' => $callbackUrl,
        ];

        $response = Http::post($this->baseUrl . '/acceptance/payment_keys', $payload);

        if ($response->failed()) {
            throw new \Exception('Payment token failed: ' . $response->body());
        }

        $token = $response->json('token');
        if (!$token) {
            throw new \Exception('No payment token returned');
        }

        return $token;
    }

    public function createUnifiedCheckout($amount, $billingData, $integrationId, $merchantOrderId)
    {
        $payload = [
            'amount' => (int)($amount * 100),
            'currency' => 'EGP',
            'payment_methods' => [13407, 13408],
            'items' => [
                [
                    'name' => 'Checkout',
                    'amount' => (int)($amount * 100),
                    'description' => 'Paymob Unified Checkout',
                    'quantity' => 1,
                ],
            ],
            'billing_data' => [
                'first_name' => $billingData['first_name'] ?? 'NA',
                'last_name' => $billingData['last_name'] ?? 'NA',
                'email' => $billingData['email'] ?? 'NA',
                'phone_number' => $billingData['phone_number'] ?? 'NA',
                'apartment' => 'NA',
                'floor' => 'NA',
                'street' => 'NA',
                'building' => 'NA',
                'city' => 'NA',
                'country' => 'EG',
                'state' => 'NA',
                'postal_code' => 'NA',
            ],
            'special_reference' => (string)$merchantOrderId,
        ];

        $response = Http::withHeaders([
            'Authorization' => "Token {$this->secretKey}",
            'Content-Type' => 'application/json',
        ])->post('https://ksa.paymob.com/v1/intention/', $payload);

        if ($response->failed()) {
            throw new \Exception('Unified checkout failed: ' . $response->body());
        }

        $clientSecret = $response->json('client_secret');
        if (!$clientSecret) {
            throw new \Exception('No client secret returned');
        }

        return "https://ksa.paymob.com/unifiedcheckout/?publicKey={$this->publicKey}&clientSecret={$clientSecret}";
    }

    public function initiatePayment($payment, $data)
    {
        $merchantOrderId = Uuid::uuid4()->toString();
        $payment->update(['merchant_order_id' => $merchantOrderId]);

        if ($this->mode === 'live') {
            return $this->createUnifiedCheckout(
                $payment->amount,
                $data['billing_data'],
                $this->integrationId,
                $merchantOrderId
            );
        }

        $order = $this->createOrder($payment->amount, $merchantOrderId);
        $payment->update(['order_id' => $order['id']]);

        $token = $this->getPaymentToken(
            $order['id'],
            $payment->amount,
            $data['billing_data'],
            $data['callback_url']
        );

        return "{$this->baseUrl}/acceptance/iframes/{$this->iframeId}?payment_token={$token}";
    }

    public function validateHMAC($data)
    {
        $transaction = $data['obj'] ?? $data;
        $received = $data['hmac'] ?? '';

        if (!$received || !$this->hmacSecret) {
            return false;
        }

        $fields = [
            'amount_cents', 'created_at', 'currency', 'error_occured', 'has_parent_transaction',
            'id', 'integration_id', 'is_3d_secure', 'is_auth', 'is_capture', 'is_refunded',
            'is_standalone_payment', 'is_voided', 'order', 'owner', 'pending',
            'source_data.pan', 'source_data.sub_type', 'source_data.type', 'success',
        ];

        $concat = '';
        foreach ($fields as $field) {
            $value = $this->extractField($transaction, $field);
            $concat .= is_bool($value) ? ($value ? 'true' : 'false') : (string)($value ?? '');
        }

        $computed = hash_hmac('sha512', $concat, $this->hmacSecret);
        return hash_equals($computed, $received);
    }

    public function processTransaction($data)
    {
        $obj = $data['obj'] ?? $data;

        return [
            'success' => $this->isSuccessful($obj),
            'transaction_id' => $obj['id'] ?? null,
            'merchant_order_id' => $obj['order']['merchant_order_id'] ?? $obj['merchant_order_id'] ?? null,
            'amount_cents' => $obj['amount_cents'] ?? null,
            'currency' => $obj['currency'] ?? null,
            'is_refunded' => filter_var($obj['is_refunded'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'is_voided' => filter_var($obj['is_voided'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'created_at' => $obj['created_at'] ?? null,
        ];
    }

    private function extractField($data, $field)
    {
        if (str_contains($field, 'source_data.')) {
            $sub = explode('.', $field)[1];
            return $data['source_data'][$sub] ?? '';
        }

        if ($field === 'order') {
            return is_array($data['order']) ? $data['order']['id'] ?? '' : $data['order'] ?? '';
        }

        return $data[$field] ?? '';
    }

    private function isSuccessful($transaction)
    {
        return !empty($transaction['success']) && empty($transaction['error_occured']) && empty($transaction['pending']);
    }
}
