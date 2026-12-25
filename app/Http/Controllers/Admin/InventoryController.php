<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index()
    {
        $movements = InventoryMovement::with('productVariant.product', 'creator')
            ->latest()
            ->paginate(10);

        return view('admin.inventory.index', compact('movements'));
    }

    public function create()
    {
        $variants = ProductVariant::with('product')
            ->where('status', 1)
            ->get();

        return view('admin.inventory.create', compact('variants'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'movement_type' => 'required|in:stock_in,stock_out',
            'quantity' => 'required|integer|min:1',
            'remarks' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($data, $request) {

            $variant = ProductVariant::lockForUpdate()
                ->findOrFail($data['product_variant_id']);

            $previousStock = $variant->stock;
            $quantity = (int) $data['quantity'];

            if ($data['movement_type'] === 'stock_out'
                && $quantity > $previousStock) {

               throw \Illuminate\Validation\ValidationException::withMessages([
    'quantity' => 'Insufficient stock available.',
]);
            }

            $newStock = $data['movement_type'] === 'stock_in'
                ? $previousStock + $quantity
                : $previousStock - $quantity;

            $variant->update([
                'stock' => $newStock,
            ]);

            InventoryMovement::create([
                'product_variant_id' => $variant->id,
                'movement_type' => $data['movement_type'],
                'quantity' => $quantity,
                'previous_stock' => $previousStock,
                'new_stock' => $newStock,
                'remarks' => $data['remarks'] ?? null,
                'created_by' => $request->user()->id,
            ]);
        });

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Inventory updated successfully.');
    }
}