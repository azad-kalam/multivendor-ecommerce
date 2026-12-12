<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    private function validateCoupon(Request $request, ?Coupon $coupon = null): array
    {
        $rules = [
            'coupon_name' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:100',
            'coupon_code' => ['required', 'string', 'max:30', Rule::unique('coupons', 'coupon_code')->ignore($coupon?->id),],
            'discount_type' => 'required|in:fixed,percentage',
            'discount_value' => ['required', 'numeric', 'min:1', $request->input('discount_type') === 'percentage' ? 'max:100' : 'numeric',],
            'min_quantity' => 'nullable|integer|min:1|max:10',
            'max_quantity' => 'nullable|integer|min:1|max:100|gte:min_quantity',
            'min_cart_value' => 'nullable|numeric|min:1',
            'max_cart_value' => 'nullable|numeric|min:1|gte:min_cart_value',
            'usage_limit_per_user' => 'nullable|integer|min:1|max:10',
            'total_usage_limit' => 'nullable|integer|min:1',
            'expire_at' => 'nullable|date|after_or_equal:start_at',
            'status' => 'required|in:0,1',
        ];

        $messages = [
            'coupon_name.max' => 'Maximum 100 characters allowed.',
            'description.string' => 'Enter a valid description.',
            'coupon_code.required' => 'Enter coupon code.',
            'coupon_code.max' => 'Maximum 30 characters allowed.',
            'coupon_code.unique' => 'Coupon code already exists.',
            'discount_type.required' => 'Select discount type.',
            'discount_type.in' => 'Invalid discount type.',
            'discount_value.required' => 'Enter discount value.',
            'discount_value.numeric' => 'Enter a valid number.',
            'discount_value.min' => 'Discount value must be at least 1.',
            'discount_value.max' => 'Percentage cannot exceed 100.',
            'min_quantity.integer' => 'Enter a whole number.',
            'min_quantity.min' => 'Minimum quantity must be 1.',
            'min_quantity.max' => 'Maximum quantity is 10.',
            'max_quantity.integer' => 'Enter a whole number.',
            'max_quantity.min' => 'Minimum quantity must be 1.',
            'max_quantity.max' => 'Maximum quantity is 100.',
            'max_quantity.gte' => 'Maximum quantity must be greater than or equal to minimum quantity.',
            'min_cart_value.numeric' => 'Enter a valid amount.',
            'min_cart_value.min' => 'Minimum cart value must be at least 1.',
            'max_cart_value.numeric' => 'Enter a valid amount.',
            'max_cart_value.min' => 'Maximum cart value must be at least 1.',
            'max_cart_value.gte' => 'Maximum cart value must be greater than or equal to minimum cart value.',
            'usage_limit_per_user.integer' => 'Enter a valid whole number.',
            'usage_limit_per_user.min' => 'Minimum usage limit is 1.',
            'usage_limit_per_user.max' => 'Maximum usage limit is 10.',
            'total_usage_limit.integer' => 'Enter a valid whole number.',
            'total_usage_limit.min' => 'Minimum usage limit is 1.',
            'expire_at.date' => 'Invalid expiry date.',
            'expire_at.after_or_equal' => 'Expiry date must be after or equal to start date.',
            'status.required' => 'Select status.',
            'status.in' => 'Invalid status.',
        ];

        return $request->validate($rules, $messages);
    }


    public function index()
    {
        $coupons = Coupon::latest()->paginate(10);
        return view('admin.coupons.CRUD.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.CRUD.create');
    }


    public function store(Request $request)
    {
        $validated = $this->validateCoupon($request);
        Coupon::create($validated);

        return redirect()
            ->route('admin.coupons.CRUD.index')
            ->with('toastr_success', 'Coupon created successfully.');
    }


    public function edit(string $id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupons.CRUD.edit', compact('coupon'));
    }


    public function update(Request $request, string $id)
    {
        $coupon = Coupon::findOrFail($id);

        $validated = $this->validateCoupon($request, $coupon);
        $coupon->update($validated);

        return redirect()
            ->route('admin.coupons.CRUD.index')
            ->with('toastr_success', 'Coupon updated successfully.');
    }


    public function destroy(int $id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();
        return redirect()->route('admin.coupons.CRUD.index')->with('toastr_success', 'Coupon deleted successfully.');
    }

    public function status(string $id)
    {
        $coupon = Coupon::findOrFail($id);

        if ($coupon->status) {
            $coupon->update(['status' => 0]);

            $message = 'Coupon inactivated successfully.';
        } else {
            $coupon->update(['status' => 1]);

            $message = 'Coupon activated successfully.';
        }
        return redirect()->route('admin.coupons.CRUD.index')->with('toastr_success', $message);
    }
}
