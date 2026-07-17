<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KPayService
{
    private string $baseUrl = 'https://admin.kpay.site';
    private string $apiKey;
    private string $secretKey;

    public function __construct()
    {
        $this->apiKey = $this->getKey('kpay_api_key', config('services.kpay.api_key'));
        $this->secretKey = $this->getKey('kpay_secret_key', config('services.kpay.secret_key'));
    }

    private function getKey(string $settingKey, ?string $envFallback): string
    {
        $encrypted = Setting::get($settingKey);
        if ($encrypted) {
            try {
                return Crypt::decryptString($encrypted);
            } catch (\Exception $e) {
                return $encrypted;
            }
        }
        return $envFallback ?? '';
    }

    private function headers(): array
    {
        return [
            'X-API-Key' => $this->apiKey,
            'X-Secret-Key' => $this->secretKey,
            'Content-Type' => 'application/json',
        ];
    }

    /**
     * Initier un paiement Mobile Money (mode USSD direct)
     */
    public function initiatePayment(array $data): array
    {
        $response = Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/api/v1/payments/init", [
                'amount' => $data['amount'],
                'provider' => $data['provider'],
                'phoneNumber' => $data['phone_number'],
                'externalId' => $data['external_id'],
                'description' => $data['description'] ?? null,
                'customerName' => $data['customer_name'] ?? null,
                'customerEmail' => $data['customer_email'] ?? null,
                'metadata' => $data['metadata'] ?? null,
            ]);

        if ($response->failed()) {
            Log::error('KPay payment init failed', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);
        }

        return [
            'success' => $response->successful(),
            'status_code' => $response->status(),
            'data' => $response->json(),
        ];
    }

    /**
     * Initier un paiement via passerelle hebergee (GATEWAY)
     */
    public function initiateGatewayPayment(array $data): array
    {
        $response = Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/api/v1/payments/init", [
                'amount' => $data['amount'],
                'externalId' => $data['external_id'],
                'returnUrl' => $data['return_url'],
                'cancelUrl' => $data['cancel_url'] ?? null,
                'description' => $data['description'] ?? null,
                'metadata' => $data['metadata'] ?? null,
            ]);

        return [
            'success' => $response->successful(),
            'status_code' => $response->status(),
            'data' => $response->json(),
        ];
    }

    /**
     * Verifier le statut d'un paiement
     */
    public function getPaymentStatus(string $paymentId): array
    {
        $response = Http::withHeaders($this->headers())
            ->get("{$this->baseUrl}/api/v1/payments/{$paymentId}");

        return [
            'success' => $response->successful(),
            'status_code' => $response->status(),
            'data' => $response->json(),
        ];
    }

    /**
     * Initier un retrait (payout) vers un vendeur
     */
    public function initiateWithdrawal(array $data): array
    {
        $response = Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/api/v1/payments/withdraw", [
                'amount' => $data['amount'],
                'provider' => $data['provider'],
                'phoneNumber' => $data['phone_number'],
                'externalId' => $data['external_id'],
                'description' => $data['description'] ?? null,
                'metadata' => $data['metadata'] ?? null,
            ]);

        if ($response->failed()) {
            Log::error('KPay withdrawal failed', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);
        }

        return [
            'success' => $response->successful(),
            'status_code' => $response->status(),
            'data' => $response->json(),
        ];
    }

    /**
     * Verifier le statut d'un retrait
     */
    public function getWithdrawalStatus(string $withdrawalId): array
    {
        $response = Http::withHeaders($this->headers())
            ->get("{$this->baseUrl}/api/v1/payments/withdraw/{$withdrawalId}");

        return [
            'success' => $response->successful(),
            'status_code' => $response->status(),
            'data' => $response->json(),
        ];
    }

    /**
     * Deviner le provider d'un numero
     */
    public function predictProvider(string $phoneNumber): array
    {
        $response = Http::withHeaders($this->headers())
            ->post("{$this->baseUrl}/api/v1/payments/predict-provider", [
                'phoneNumber' => $phoneNumber,
            ]);

        return [
            'success' => $response->successful(),
            'data' => $response->json(),
        ];
    }

    /**
     * Consulter le solde wallet
     */
    public function getBalance(): array
    {
        $response = Http::withHeaders($this->headers())
            ->get("{$this->baseUrl}/api/v1/payments/balance");

        return [
            'success' => $response->successful(),
            'data' => $response->json(),
        ];
    }

    /**
     * Verifier la signature webhook
     */
    public function verifyWebhookSignature(string $rawBody, string $signature): bool
    {
        $webhookSecret = $this->getKey('kpay_webhook_secret', config('services.kpay.webhook_secret'));
        $computed = hash_hmac('sha256', $rawBody, $webhookSecret);
        return hash_equals($computed, $signature);
    }
}
