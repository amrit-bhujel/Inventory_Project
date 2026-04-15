<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Order;
use App\Models\Booking;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function initiatePayment(int $entityId, string $type)
    {
        if ($type === 'order') {
            $entity = Order::findOrFail($entityId);
            $amount = $entity->final_amount;
            $successUrl = route('api.payment.success', ['order_id' => $entityId]);
            $cancelUrl = route('api.payment.cancel', ['order_id' => $entityId]);
        } elseif ($type === 'booking') {
            $entity = Booking::findOrFail($entityId);
            $amount = $entity->total_price;
            $successUrl = route('api.payment.success', ['booking_id' => $entityId]);
            $cancelUrl = route('api.payment.cancel', ['booking_id' => $entityId]);
        } else {
            throw ValidationException::withMessages([
                'type' => ['Invalid payment type.'],
            ]);
        }

        // Stripe session creation logic (Simplified)
        /*
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'E-commerce Purchase',
                    ],
                    'unit_amount' => $amount * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
        ]);
        */

        // For demo: simulation of payment
        return [
            'id' => uniqid('stripe_'),
            'amount' => $amount,
            'message' => 'Simulated checkout session initiated.',
            'url' => $successUrl . '&simulation=true',
        ];
    }

    public function recordPayment(array $data)
    {
        $payment = Payment::create([
            'order_id' => $data['order_id'] ?? null,
            'booking_id' => $data['booking_id'] ?? null,
            'transaction_id' => $data['transaction_id'],
            'amount' => $data['amount'],
            'payment_status' => 'paid',
            'payment_method' => $data['payment_method'],
        ]);

        if (isset($data['order_id'])) {
            $order = Order::find($data['order_id']);
            if ($order) {
                $order->update(['status' => 'paid']);
            }
        }

        if (isset($data['booking_id'])) {
            $booking = Booking::find($data['booking_id']);
            if ($booking) {
                $booking->update(['status' => 'accepted']);
            }
        }

        return $payment;
    }
}
