@extends('layouts.master_layout', ['title' => 'coupon edit'])
@section('content')
    @include('inc.headers.admin.admin_header')
    @include('inc.asidebar.admin.admin_asidebar')
    <main id="main" style="margin-top: 80px; padding: 10px">
        <div class="row">
            <div class="col-12">
                <div class="pagetitle">
                    <span class="btn btn-outline-secondary p-1 text-capitalize video-thumbnail">
                        @auth
                            {{ auth()->user()->role }}
                        @else
                            Guest
                        @endauth
                    </span>
                    <nav aria-label="breadcrumb" class="d-flex my-1">
                        <ol class="breadcrumb m-0 mb-1">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">
                                    <span class="small">Dashboard</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.coupons.CRUD.index') }}">
                                    <span class="small">Coupons</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <span>Edit</span>
                            </li>
                            <li>
                                <a href="{{ url()->previous() }}" class="btn btn-dark text-white back ms-2 px-1 py-0"
                                    aria-label="Go back">
                                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                                </a>
                            </li>
                        </ol>
                    </nav>
                </div>

                <div class="text-center mb-3">
                    <h1 class="table-heading">Edit Coupon</h1>
                </div>
                <form action="{{ route('admin.coupons.CRUD.update', $coupon->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row gx-2">
                        <div class="col-md-6">
                            <div class="card common_card p-3">
                                <div class="card-header p-0 border-0">
                                    <h3 class="card-title text-center fw-bold">Coupon Information</h3>
                                </div>

                                <div class="card-body">
                                    <div class="position-relative mb-4">
                                        <label for="coupon_name"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Coupon Name
                                        </label>

                                        <input type="text" name="coupon_name" id="coupon_name"
                                            value="{{ old('coupon_name', $coupon->coupon_name) }}"
                                            class="form-control p-2 @error('coupon_name') is-invalid @enderror"
                                            placeholder="Enter coupon name" maxlength="100">

                                        @error('coupon_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative mb-4">
                                        <label for="description"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Description
                                        </label>

                                        <textarea style="resize: none; overflow-y: scroll;" name="description" id="description" rows="4" maxlength="100"
                                            class="form-control p-2 @error('description') is-invalid @enderror" placeholder="Enter coupon description">{{ old('description', $coupon->description) }}</textarea>

                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative mb-4">
                                        <label for="coupon_code"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Coupon Code <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" name="coupon_code" id="coupon_code" maxlength="30"
                                            value="{{ old('coupon_code', $coupon->coupon_code) }}"
                                            class="form-control p-2 @error('coupon_code') is-invalid @enderror"
                                            placeholder="Enter coupon code" required>

                                        @error('coupon_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative mb-4">
                                        <label for="status"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Status <span class="text-danger">*</span>
                                        </label>

                                        <select name="status" id="status"
                                            class="form-select p-2 @error('status') is-invalid @enderror" required>
                                            <option value="" disabled hidden>Select any option</option>
                                            <option value="1"
                                                {{ old('status', $coupon->status) == '1' ? 'selected' : '' }}>
                                                Active
                                            </option>
                                            <option value="0"
                                                {{ old('status', $coupon->status) == '0' ? 'selected' : '' }}>
                                                Inactive
                                            </option>
                                        </select>

                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative mb-4">
                                        <label for="usage_limit_per_user"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Usage Limit <span class="text-danger ms-1">[ single user ]</span>
                                        </label>

                                        <input type="number" name="usage_limit_per_user" id="usage_limit_per_user"
                                            min="1"
                                            value="{{ old('usage_limit_per_user', $coupon->usage_limit_per_user) }}"
                                            class="form-control p-2 @error('usage_limit_per_user') is-invalid @enderror"
                                            placeholder="Enter user usage limit">

                                        @error('usage_limit_per_user')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative">
                                        <label for="total_usage_limit"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Usage Limit <span class="text-danger ms-1">[ all users ]</span>
                                        </label>

                                        <input type="number" name="total_usage_limit" id="total_usage_limit" min="1"
                                            value="{{ old('total_usage_limit', $coupon->total_usage_limit) }}"
                                            class="form-control p-2 @error('total_usage_limit') is-invalid @enderror"
                                            placeholder="Enter total usage limit">

                                        @error('total_usage_limit')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card common_card p-3">
                                <div class="card-header p-0 border-0">
                                    <h3 class="card-title text-center fw-bold">Coupon Restrictions</h3>
                                </div>

                                <div class="card-body">
                                    <div class="position-relative mb-4">
                                        <label for="min_quantity"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Minimum Quantity
                                        </label>

                                        <select name="min_quantity" id="min_quantity"
                                            class="form-select p-2 @error('min_quantity') is-invalid @enderror">
                                            <option value="" disabled selected>Select Minimum Quantity</option>

                                            @for ($i = 1; $i <= 10; $i++)
                                                <option value="{{ $i }}"
                                                    {{ (string) old('min_quantity', $coupon->min_quantity) === (string) $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>

                                        @error('min_quantity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative mb-4">
                                        <label for="max_quantity"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Maximum Quantity
                                        </label>

                                        <select name="max_quantity" id="max_quantity"
                                            class="form-select p-2 @error('max_quantity') is-invalid @enderror">
                                            <option value="" disabled selected>Select Maximum Quantity</option>

                                            @for ($i = 1; $i <= 100; $i++)
                                                <option value="{{ $i }}"
                                                    {{ (string) old('max_quantity', $coupon->max_quantity) === (string) $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>

                                        @error('max_quantity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative mb-4">
                                        <label for="min_cart_value"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Minimum Cart Value
                                        </label>

                                        <input type="number" name="min_cart_value" id="min_cart_value" min="1"
                                            step="0.01" value="{{ old('min_cart_value', $coupon->min_cart_value) }}"
                                            class="form-control p-2 @error('min_cart_value') is-invalid @enderror"
                                            placeholder="Enter minimum cart value">

                                        @error('min_cart_value')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative mb-4">
                                        <label for="max_cart_value"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Maximum Cart Value
                                        </label>

                                        <input type="number" name="max_cart_value" id="max_cart_value" min="1"
                                            value="{{ old('max_cart_value', $coupon->max_cart_value) }}"
                                            class="form-control p-2 @error('max_cart_value') is-invalid @enderror"
                                            placeholder="Enter maximum cart value">

                                        @error('max_cart_value')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative mb-4">
                                        <label for="discount_type"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Discount Type <span class="text-danger">*</span>
                                        </label>

                                        <select name="discount_type" id="discount_type"
                                            class="form-select p-2 @error('discount_type') is-invalid @enderror" required>
                                            <option value="" disabled hidden>Select any option</option>

                                            <option value="fixed"
                                                {{ old('discount_type', $coupon->discount_type) == 'fixed' ? 'selected' : '' }}>
                                                Fixed
                                            </option>

                                            <option value="percentage"
                                                {{ old('discount_type', $coupon->discount_type) == 'percentage' ? 'selected' : '' }}>
                                                Percentage
                                            </option>
                                        </select>

                                        @error('discount_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative mb-4">
                                        <label for="discount_value"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Discount Value <span class="text-danger">*</span>
                                        </label>

                                        <input type="number" name="discount_value" id="discount_value" min="1"
                                            value="{{ old('discount_value', $coupon->discount_value) }}"
                                            class="form-control p-2 @error('discount_value') is-invalid @enderror"
                                            placeholder="Enter discount value" required>

                                        @error('discount_value')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="position-relative">
                                        <label for="expire_at"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Expire Date
                                        </label>

                                        <input type="date" name="expire_at" id="expire_at"
                                            value="{{ old('expire_at', $coupon->expire_at ? \Carbon\Carbon::parse($coupon->expire_at)->format('Y-m-d') : '') }}"
                                            class="form-control p-2 @error('expire_at') is-invalid @enderror">

                                        @error('expire_at')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-outline-success">
                                Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
