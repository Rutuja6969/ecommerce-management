<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    // Get My Addresses
    public function index(Request $request)
    {
        $addresses = Address::where('user_id', $request->user()->id)
            ->orderByDesc('is_default')
            ->get();

        return response()->json([
            'message' => 'Addresses retrieved successfully.',
            'addresses' => $addresses,
        ]);
    }

    // Add Address
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'postal_code' => 'required|string|max:20',
            'country' => 'nullable|string|max:255',
            'is_default' => 'sometimes|boolean',
        ]);

        $address = DB::transaction(function () use ($request, $data) {

            $userId = $request->user()->id;

            $isDefault = ($data['is_default'] ?? false)
                || !Address::where('user_id', $userId)->exists();

            if ($isDefault) {
                Address::where('user_id', $userId)
                    ->update(['is_default' => false]);
            }

            return Address::create([
                'user_id' => $userId,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address_line_1' => $data['address_line_1'],
                'address_line_2' => $data['address_line_2'] ?? null,
                'city' => $data['city'],
                'state' => $data['state'],
                'postal_code' => $data['postal_code'],
                'country' => $data['country'] ?? 'India',
                'is_default' => $isDefault,
            ]);
        });

        return response()->json([
            'message' => 'Address added successfully.',
            'address' => $address,
        ], 201);
    }

    // Get Address Details
    public function show(Request $request, $id)
    {
        $address = Address::where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'message' => 'Address retrieved successfully.',
            'address' => $address,
        ]);
    }

    // Update Address
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|max:20',
            'address_line_1' => 'sometimes|required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'sometimes|required|string|max:255',
            'state' => 'sometimes|required|string|max:255',
            'postal_code' => 'sometimes|required|string|max:20',
            'country' => 'sometimes|required|string|max:255',
        ]);

        $address = Address::where('user_id', $request->user()->id)
            ->findOrFail($id);

        $address->update($data);

        return response()->json([
            'message' => 'Address updated successfully.',
            'address' => $address->fresh(),
        ]);
    }

    // Delete Address
    public function destroy(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {

            $address = Address::where('user_id', $request->user()->id)
                ->findOrFail($id);

            $wasDefault = $address->is_default;

            $address->delete();

            if ($wasDefault) {
                $nextAddress = Address::where('user_id', $request->user()->id)
                    ->orderBy('id')
                    ->first();

                if ($nextAddress) {
                    $nextAddress->update(['is_default' => true]);
                }
            }
        });

        return response()->json([
            'message' => 'Address deleted successfully.',
        ]);
    }

    // Set Default Address
    public function setDefault(Request $request, $id)
    {
        $address = DB::transaction(function () use ($request, $id) {

            $userId = $request->user()->id;

            $address = Address::where('user_id', $userId)
                ->findOrFail($id);

            Address::where('user_id', $userId)
                ->update(['is_default' => false]);

            $address->update(['is_default' => true]);

            return $address;
        });

        return response()->json([
            'message' => 'Default address updated successfully.',
            'address' => $address,
        ]);
    }
}