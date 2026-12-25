<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function getCart(Request $request)
    {
        return Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);
    }

    private function cartResponse($cart, $message)
    {
        $cart->load('items.productVariant.product');

        $items = $cart->items->map(function ($item) {
            $variant = $item->productVariant;
            $price = (float) ($variant->price ?? $variant->product->discount_price ?? $variant->product->price);

            return [
                'id' => $item->id,
                'product_name' => $variant->product->name,
                'sku' => $variant->sku,
                'size' => $variant->size,
                'color' => $variant->color,
                'price' => $price,
                'quantity' => $item->quantity,
                'subtotal' => round($price * $item->quantity, 2),
            ];
        });

        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => [
                'items' => $items,
                'total' => round($items->sum('subtotal'), 2),
            ],
        ]);
    }

    public function index(Request $request)
    {
        return $this->cartResponse(
            $this->getCart($request),
            'Cart fetched successfully.'
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_variant_id' => 'required|integer|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::with('product')
            ->where('status', 1)
            ->findOrFail($data['product_variant_id']);

        if (!$variant->product || !$variant->product->status) {
            return response()->json([
                'status' => false,
                'message' => 'Product is unavailable.',
            ], 422);
        }

        $cart = $this->getCart($request);

        DB::transaction(function () use ($cart, $variant, $data) {
            $item = $cart->items()
                ->where('product_variant_id', $variant->id)
                ->lockForUpdate()
                ->first();

            $quantity = ($item?->quantity ?? 0) + $data['quantity'];

            if ($quantity > $variant->stock) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Insufficient stock available.',
                ]);
            }

            $cart->items()->updateOrCreate(
                ['product_variant_id' => $variant->id],
                ['quantity' => $quantity]
            );
        });

        return $this->cartResponse($cart, 'Item added to cart successfully.');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getCart($request);
        $item = $cart->items()->findOrFail($id);

        if ($data['quantity'] > $item->productVariant->stock) {
            return response()->json([
                'status' => false,
                'message' => 'Insufficient stock available.',
            ], 422);
        }

        $item->update(['quantity' => $data['quantity']]);

        return $this->cartResponse($cart, 'Cart updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $cart = $this->getCart($request);
        $cart->items()->findOrFail($id)->delete();

        return $this->cartResponse($cart, 'Item removed successfully.');
    }

    public function clear(Request $request)
    {
        $cart = $this->getCart($request);
        $cart->items()->delete();

        return $this->cartResponse($cart, 'Cart cleared successfully.');
    }
}