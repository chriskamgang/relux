<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\KPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(private KPayService $kpay)
    {
    }

    /**
     * Recevoir les webhooks KPay
     */
    public function handleKPay(Request $request)
    {
        $rawBody = $request->getContent();
        $signature = $request->header('X-KPAY-Signature', '');
        $event = $request->header('X-KPAY-Event', '');

        if (!$this->kpay->verifyWebhookSignature($rawBody, $signature)) {
            Log::warning('KPay webhook: invalid signature', [
                'event' => $event,
                'ip' => $request->ip(),
            ]);
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $data = json_decode($rawBody, true);

        Log::info('KPay webhook received', [
            'event' => $event,
            'payment_id' => $data['paymentId'] ?? null,
            'status' => $data['status'] ?? null,
            'external_id' => $data['externalId'] ?? null,
        ]);

        $payment = Payment::where('external_id', $data['externalId'] ?? '')->first();

        if (!$payment) {
            $payment = Payment::where('kpay_id', $data['paymentId'] ?? '')->first();
        }

        if (!$payment) {
            Log::warning('KPay webhook: payment not found', ['data' => $data]);
            return response()->json(['message' => 'Payment not found'], 200);
        }

        // Idempotence: si deja dans un etat terminal, ignorer
        if (in_array($payment->status, ['completed', 'failed', 'cancelled'])) {
            return response()->json(['message' => 'Already processed'], 200);
        }

        $newStatus = strtolower($data['status'] ?? 'pending');

        $payment->update([
            'status' => $newStatus,
            'kpay_reference' => $data['reference'] ?? $payment->kpay_reference,
            'completed_at' => $newStatus === 'completed' ? ($data['completedAt'] ?? now()) : null,
            'failure_reason' => $data['failureReason'] ?? null,
        ]);

        // Traiter selon le type d'evenement
        if (str_starts_with($event, 'payment.')) {
            $this->handlePaymentEvent($payment, $newStatus, $data);
        } elseif (str_starts_with($event, 'payout.')) {
            $this->handlePayoutEvent($payment, $newStatus, $data);
        }

        return response()->json(['message' => 'OK'], 200);
    }

    private function handlePaymentEvent(Payment $payment, string $status, array $data): void
    {
        if ($status === 'completed') {
            $payment->update([
                'net_amount' => $data['netAmount'] ?? null,
                'fee_amount' => $data['feeAmount'] ?? null,
            ]);

            $order = $payment->order;
            $order->update([
                'status' => 'paid',
                'payment_status' => 'paid',
                'transaction_id' => $payment->kpay_reference,
                'paid_at' => now(),
            ]);

            Log::info("Order {$order->order_number} marked as paid via KPay webhook");
        }

        if ($status === 'failed' || $status === 'cancelled') {
            $order = $payment->order;
            if ($order->status === 'pending') {
                $order->product->update(['status' => 'active']);
            }

            $reason = $data['failureReason'] ?? 'N/A';
            Log::info("Payment {$payment->external_id} {$status}: {$reason}");
        }
    }

    private function handlePayoutEvent(Payment $payment, string $status, array $data): void
    {
        if ($status === 'completed') {
            Log::info("Payout {$payment->external_id} completed to {$payment->phone_number}");
        }

        if ($status === 'failed') {
            $reason = $data['failureReason'] ?? 'N/A';
            Log::warning("Payout {$payment->external_id} failed: {$reason}");
        }
    }
}
