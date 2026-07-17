<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\KPayService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private KPayService $kpay)
    {
    }

    /**
     * Initier un paiement pour une commande (mode USSD)
     */
    public function initiate(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'provider' => 'required|string',
            'phone_number' => 'required|string',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        if ($order->buyer_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorise.'], 403);
        }

        if ($order->payment_status === 'paid') {
            return response()->json(['message' => 'Cette commande est deja payee.'], 422);
        }

        $externalId = 'RLX-PAY-' . $order->order_number . '-' . time();

        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'type' => 'deposit',
            'external_id' => $externalId,
            'provider' => $validated['provider'],
            'phone_number' => $validated['phone_number'],
            'amount' => $order->amount,
            'currency' => $order->currency ?? 'XAF',
            'status' => 'pending',
            'metadata' => [
                'order_number' => $order->order_number,
                'buyer_name' => $request->user()->name,
            ],
        ]);

        $result = $this->kpay->initiatePayment([
            'amount' => (int) $order->amount,
            'provider' => $validated['provider'],
            'phone_number' => $validated['phone_number'],
            'external_id' => $externalId,
            'description' => "Paiement commande {$order->order_number} - Relux",
            'customer_name' => $request->user()->name,
            'customer_email' => $request->user()->email,
            'metadata' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ],
        ]);

        if (!$result['success']) {
            $payment->update([
                'status' => 'failed',
                'failure_reason' => $result['data']['message'] ?? 'Erreur inconnue',
            ]);

            return response()->json([
                'message' => $result['data']['message'] ?? 'Erreur lors de l\'initialisation du paiement.',
            ], $result['status_code']);
        }

        $payment->update([
            'kpay_id' => $result['data']['id'] ?? null,
            'kpay_reference' => $result['data']['reference'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Paiement initie. Validez sur votre telephone.',
            'payment_id' => $payment->id,
            'kpay_id' => $result['data']['id'] ?? null,
            'status' => 'pending',
        ], 201);
    }

    /**
     * Initier un paiement via passerelle hebergee KPay
     */
    public function initiateGateway(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        if ($order->buyer_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorise.'], 403);
        }

        if ($order->payment_status === 'paid') {
            return response()->json(['message' => 'Cette commande est deja payee.'], 422);
        }

        $externalId = 'RLX-GW-' . $order->order_number . '-' . time();

        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $request->user()->id,
            'type' => 'deposit',
            'external_id' => $externalId,
            'phone_number' => $request->user()->phone ?? '',
            'amount' => $order->amount,
            'currency' => $order->currency ?? 'XAF',
            'status' => 'pending',
        ]);

        $result = $this->kpay->initiateGatewayPayment([
            'amount' => (int) $order->amount,
            'external_id' => $externalId,
            'return_url' => config('app.url') . '/api/payments/gateway-return',
            'cancel_url' => config('app.url') . '/api/payments/gateway-cancel',
            'description' => "Paiement commande {$order->order_number} - Relux",
            'metadata' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
            ],
        ]);

        if (!$result['success']) {
            $payment->update([
                'status' => 'failed',
                'failure_reason' => $result['data']['message'] ?? 'Erreur inconnue',
            ]);

            return response()->json([
                'message' => $result['data']['message'] ?? 'Erreur lors de l\'initialisation.',
            ], $result['status_code']);
        }

        $payment->update([
            'kpay_id' => $result['data']['id'] ?? null,
            'kpay_reference' => $result['data']['reference'] ?? null,
            'gateway_url' => $result['data']['gatewayUrl'] ?? null,
        ]);

        return response()->json([
            'message' => 'Redirectez vers la page de paiement.',
            'payment_id' => $payment->id,
            'gateway_url' => $result['data']['gatewayUrl'] ?? null,
        ], 201);
    }

    /**
     * Verifier le statut d'un paiement
     */
    public function status(Request $request, Payment $payment)
    {
        if ($payment->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorise.'], 403);
        }

        if ($payment->kpay_id && !in_array($payment->status, ['completed', 'failed', 'cancelled'])) {
            $result = $this->kpay->getPaymentStatus($payment->kpay_id);

            if ($result['success'] && isset($result['data']['status'])) {
                $kpayStatus = strtolower($result['data']['status']);
                $payment->update([
                    'status' => $kpayStatus,
                    'net_amount' => $result['data']['netAmount'] ?? null,
                    'fee_amount' => $result['data']['feeAmount'] ?? null,
                    'completed_at' => $kpayStatus === 'completed' ? now() : null,
                    'failure_reason' => $result['data']['failureReason'] ?? null,
                ]);

                if ($kpayStatus === 'completed') {
                    $this->markOrderPaid($payment);
                }
            }
        }

        return response()->json([
            'payment_id' => $payment->id,
            'status' => $payment->status,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'provider' => $payment->provider,
            'failure_reason' => $payment->failure_reason,
            'completed_at' => $payment->completed_at,
        ]);
    }

    /**
     * Deviner le provider d'un numero
     */
    public function predictProvider(Request $request)
    {
        $request->validate(['phone_number' => 'required|string']);

        $result = $this->kpay->predictProvider($request->phone_number);

        if (!$result['success']) {
            return response()->json(['message' => 'Impossible de determiner l\'operateur.'], 422);
        }

        return response()->json($result['data']);
    }

    /**
     * Marquer la commande comme payee
     */
    private function markOrderPaid(Payment $payment): void
    {
        $order = $payment->order;
        $order->update([
            'status' => 'paid',
            'payment_status' => 'paid',
            'transaction_id' => $payment->kpay_reference,
            'paid_at' => now(),
        ]);
    }
}
