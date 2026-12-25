<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function pay(Request $request, $id)
    {
        $data = $request->validate([
            'status' => 'required|in:successful,failed',
        ]);

        $payment = DB::transaction(function () use ($request, $id, $data) {

            $order = Order::where('user_id', $request->user()->id)
                ->where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->payment_method !== 'mock_online') {
                throw ValidationException::withMessages([
                    'payment' => 'Online payment is not allowed for this order.',
                ]);
            }

            if ($order->payment_status === 'successful') {
                throw ValidationException::withMessages([
                    'payment' => 'Payment is already completed.',
                ]);
            }

            if ($order->order_status === 'cancelled') {
                throw ValidationException::withMessages([
                    'payment' => 'Cannot pay for a cancelled order.',
                ]);
            }

            $status = $data['status'];

            $payment = $order->payments()->create([
                'payment_reference' => 'PAY-' . strtoupper(Str::random(12)),
                'payment_method' => 'mock_online',
                'amount' => $order->total_amount,
                'status' => $status,
                'gateway_response' => [
                    'message' => 'Mock payment ' . $status,
                ],
                'paid_at' => $status === 'successful' ? now() : null,
            ]);

            $order->update([
                'payment_status' => $status,
            ]);

            return $payment;
        }, 3);

        return response()->json([
            'message' => 'Payment processed successfully.',
            'payment' => $payment,
        ]);
    }

    public function history(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        return response()->json([
            'message' => 'Payment history retrieved successfully.',
            'payments' => $order->payments,
        ]);
    }
}