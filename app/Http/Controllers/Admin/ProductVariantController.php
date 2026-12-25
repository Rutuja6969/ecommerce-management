<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductVariantController extends Controller
{
    public function index()
    {
        $variants = ProductVariant::with('product')->latest()->paginate(10);

        return view('admin.variants.index', compact('variants'));
    }

    public function create()
    {
        $products = Product::where('status', 1)->get();

        return view('admin.variants.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'sku' => 'required|string|max:255|unique:product_variants,sku',
            'size' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|boolean',
        ]);

        ProductVariant::create($data);

        return redirect()->route('admin.variants.index')
            ->with('success', 'Variant created successfully.');
    }

    public function edit(ProductVariant $variant)
    {
        $products = Product::where('status', 1)
            ->orWhere('id', $variant->product_id)
            ->get();

        return view('admin.variants.edit', compact('variant', 'products'));
    }

    public function update(Request $request, ProductVariant $variant)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_variants', 'sku')->ignore($variant->id),
            ],
            'size' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|boolean',
        ]);

        $variant->update($data);

        return redirect()->route('admin.variants.index')
            ->with('success', 'Variant updated successfully.');
    }

    public function destroy(ProductVariant $variant)
    {
        $variant->delete();

        return redirect()->route('admin.variants.index')
            ->with('success', 'Variant deleted successfully.');
    }
}