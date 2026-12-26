<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string',
        ]);

        $user = $request->user();

        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            return response()->json([
                'message' => 'Your cart is empty.',
            ], 422);
        }

    $items = $cart->items()->with('productVariant')->get();

        if ($items->isEmpty()) {
            return response()->json([
                'message' => 'Your cart is empty.',
            ], 422);
        }

        $total = $items->sum(function ($item) {
           return $item->quantity * ($item->productVariant->price ?? 0);
        });

        $coupon = Coupon::where('code', strtoupper(trim($data['code'])))
            ->where('status', true)
            ->first();

        if (!$coupon ||
            ($coupon->starts_at && $coupon->starts_at->isFuture()) ||
            ($coupon->expires_at && $coupon->expires_at->isPast())) {
            return response()->json([
                'message' => 'Coupon is invalid or expired.',
            ], 422);
        }

        if ($total < $coupon->min_cart_value) {
            return response()->json([
                'message' => 'Minimum cart value is '.$coupon->min_cart_value,
            ], 422);
        }

        if ($coupon->max_usage !== null &&
            $coupon->usages()->count() >= $coupon->max_usage) {
            return response()->json([
                'message' => 'Coupon usage limit reached.',
            ], 422);
        }

        if ($coupon->max_usage_per_user !== null &&
            $coupon->usages()->where('user_id', $user->id)->count()
                >= $coupon->max_usage_per_user) {
            return response()->json([
                'message' => 'Your coupon usage limit has been reached.',
            ], 422);
        }

        $discount = $coupon->type === 'percentage'
            ? $total * $coupon->value / 100
            : $coupon->value;

        if ($coupon->max_discount !== null) {
            $discount = min($discount, $coupon->max_discount);
        }

        $discount = min($discount, $total);

        return response()->json([
            'message' => 'Coupon is valid.',
            'coupon_code' => $coupon->code,
            'subtotal' => round($total, 2),
            'discount' => round($discount, 2),
            'total' => round($total - $discount, 2),
        ]);
    }
}