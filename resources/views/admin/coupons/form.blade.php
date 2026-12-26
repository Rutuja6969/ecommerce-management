@csrf

<div class="mb-2">
    <label>Coupon Code</label>
    <input class="form-control" name="code"
        value="{{ old('code', $coupon->code ?? '') }}" required>
</div>

<div class="mb-2">
    <label>Type</label>
    <select class="form-select" name="type">
        @foreach(['percentage', 'fixed'] as $type)
            <option value="{{ $type }}"
                @selected(old('type', $coupon->type ?? '') === $type)>
                {{ ucfirst($type) }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-2">
    <label>Discount Value</label>
    <input class="form-control" type="number" step="0.01"
        name="value" value="{{ old('value', $coupon->value ?? '') }}" required>
</div>

<div class="mb-2">
    <label>Minimum Cart Value</label>
    <input class="form-control" type="number" step="0.01"
        name="min_cart_value" value="{{ old('min_cart_value', $coupon->min_cart_value ?? 0) }}">
</div>

<div class="mb-2">
    <label>Maximum Discount</label>
    <input class="form-control" type="number" step="0.01"
        name="max_discount" value="{{ old('max_discount', $coupon->max_discount ?? '') }}">
</div>

<div class="mb-2">
    <label>Maximum Usage</label>
    <input class="form-control" type="number"
        name="max_usage" value="{{ old('max_usage', $coupon->max_usage ?? '') }}">
</div>

<div class="mb-2">
    <label>Maximum Usage Per User</label>
    <input class="form-control" type="number"
        name="max_usage_per_user" value="{{ old('max_usage_per_user', $coupon->max_usage_per_user ?? '') }}">
</div>

<div class="mb-2">
    <label>Starts At</label>
    <input class="form-control" type="datetime-local"
        name="starts_at" value="{{ old('starts_at', isset($coupon->starts_at) ? $coupon->starts_at->format('Y-m-d\TH:i') : '') }}">
</div>

<div class="mb-2">
    <label>Expires At</label>
    <input class="form-control" type="datetime-local"
        name="expires_at" value="{{ old('expires_at', isset($coupon->expires_at) ? $coupon->expires_at->format('Y-m-d\TH:i') : '') }}">
</div>

<div class="mb-3">
    <label>Status</label>
    <select class="form-select" name="status">
        <option value="1" @selected((string) old('status', $coupon->status ?? 1) === '1')>Active</option>
        <option value="0" @selected((string) old('status', $coupon->status ?? 1) === '0')>Inactive</option>
    </select>
</div>

<button type="submit" class="btn btn-success">
    Save Coupon
</button>