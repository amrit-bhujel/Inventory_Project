<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function pay(Request $request)
    {
        $validatedData = $request->validate([
            'entity_id' => 'required|integer',
            'type' => 'required|in:order,booking',
        ]);

        $paymentInfo = $this->paymentService->initiatePayment($validatedData['entity_id'], $validatedData['type']);

        return response()->json([
            'success' => true,
            'message' => 'Payment session initiated.',
            'data' => $paymentInfo
        ]);
    }

    public function success(Request $request)
    {
        $validatedData = $request->validate([
            'order_id' => 'nullable|exists:orders,id',
            'booking_id' => 'nullable|exists:bookings,id',
            'transaction_id' => 'required|unique:payments,transaction_id',
            'amount' => 'required|numeric',
            'payment_method' => 'required|string',
        ]);

        $payment = $this->paymentService->recordPayment($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Payment successful and recorded.',
            'data' => $payment
        ]);
    }
}
