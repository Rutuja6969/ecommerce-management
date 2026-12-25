<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Place Order
    public function store(Request $request)
    {
        $data = $request->validate([
            'address_id' => 'required|integer',
            'payment_method' => 'required|in:cod,mock_online',
            'notes' => 'nullable|string|max:1000',
        ]);

        $order = DB::transaction(function () use ($request, $data) {

            $address = Address::where('user_id', $request->user()->id)
                ->where('id', $data['address_id'])
                ->firstOrFail();

            $cart = Cart::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $cartItems = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->orderBy('product_variant_id')
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $preparedItems = [];
            $subtotal = 0;

            foreach ($cartItems as $cartItem) {

                $variant = ProductVariant::with('product')
                    ->where('id', $cartItem->product_variant_id)
                    ->lockForUpdate()
                    ->first();

                if (!$variant || !$variant->product) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product is no longer available.',
                    ]);
                }

                if ($variant->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'stock' => 'Insufficient stock for ' .
                            $variant->product->name,
                    ]);
                }

                $price = $variant->price
                    ?? $variant->product->discount_price
                    ?? $variant->product->price;

                $price = (float) $price;
                $itemTotal = round($price * $cartItem->quantity, 2);

                $subtotal += $itemTotal;

                $preparedItems[] = [
                    'variant' => $variant,
                    'quantity' => $cartItem->quantity,
                    'price' => $price,
                    'total' => $itemTotal,
                ];
            }

            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(
                    Str::random(12)
                ),
                'user_id' => $request->user()->id,
                'address_id' => $address->id,
                'recipient_name' => $address->name,
                'phone' => $address->phone,
                'address_line_1' => $address->address_line_1,
                'address_line_2' => $address->address_line_2,
                'city' => $address->city,
                'state' => $address->state,
                'postal_code' => $address->postal_code,
                'country' => $address->country,
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'delivery_charge' => 0,
                'total_amount' => $subtotal,
                'order_status' => 'pending',
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($preparedItems as $item) {

                $variant = $item['variant'];
                $oldStock = $variant->stock;
                $newStock = $oldStock - $item['quantity'];

                $order->items()->create([
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_sku' => $variant->sku,
                    'variant_details' => implode(' / ', array_filter([
                        $variant->size,
                        $variant->color,
                    ])),
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'discount_amount' => 0,
                    'total_amount' => $item['total'],
                ]);

                $variant->update([
                    'stock' => $newStock,
                ]);

                DB::table('inventory_movements')->insert([
                    'product_variant_id' => $variant->id,
                    'movement_type' => 'order',
                    'quantity' => $item['quantity'],
                    'previous_stock' => $oldStock,
                    'new_stock' => $newStock,
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'remarks' => 'Stock deducted for order',
                    'created_by' => $request->user()->id,
                    'created_at' => now(),
                ]);
            }

            DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->delete();

            return $order->load('items');

        }, 3);

        return response()->json([
            'message' => 'Order placed successfully.',
            'order' => $order,
        ], 201);
    }

    // Get My Orders
    public function index(Request $request)
    {
        $orders = Order::with('items')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Orders retrieved successfully.',
            'orders' => $orders,
        ]);
    }

    // Get Order Details
    public function show(Request $request, $id)
    {
        $order = Order::with('items')
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        return response()->json([
            'message' => 'Order retrieved successfully.',
            'order' => $order,
        ]);
    }

       // Cancel Order
    public function cancel(Request $request, $id)
    {
        $order = DB::transaction(function () use ($request, $id) {

            $order = Order::where('user_id', $request->user()->id)
                ->where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($order->order_status, [
                'pending',
                'confirmed',
            ])) {
                throw ValidationException::withMessages([
                    'order' => 'This order cannot be cancelled.',
                ]);
            }

            $items = $order->items()
                ->orderBy('product_variant_id')
                ->get();

            foreach ($items as $item) {

                $variant = ProductVariant::where(
                    'id',
                    $item->product_variant_id
                )->lockForUpdate()->firstOrFail();

                $oldStock = $variant->stock;
                $newStock = $oldStock + $item->quantity;

                $variant->update([
                    'stock' => $newStock,
                ]);

                DB::table('inventory_movements')->insert([
                    'product_variant_id' => $variant->id,
                    'movement_type' => 'cancellation',
                    'quantity' => $item->quantity,
                    'previous_stock' => $oldStock,
                    'new_stock' => $newStock,
                    'reference_type' => 'order',
                    'reference_id' => $order->id,
                    'remarks' => 'Stock restored after cancellation',
                    'created_by' => $request->user()->id,
                    'created_at' => now(),
                ]);
            }

            if ($order->payment_status === 'successful') {
                $order->payments()
                    ->where('status', 'successful')
                    ->update([
                        'status' => 'refunded',
                    ]);
            }

            $order->update([
                'order_status' => 'cancelled',
                'payment_status' => $order->payment_status === 'successful'
                    ? 'refunded'
                    : $order->payment_status,
            ]);

            return $order->load('items');

        }, 3);

        return response()->json([
            'message' => 'Order cancelled successfully.',
            'order' => $order,
        ]);
    }
}