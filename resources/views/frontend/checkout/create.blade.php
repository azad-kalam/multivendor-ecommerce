@extends('layouts.master_layout', ['title' => 'Checkout'])

@section('content')
    @include('inc.headers.global.global_header')


    @if (Auth::check() && (int) cart_item_quantity() >= 1)
        <a href="{{ route('user.orders.index') }}" class="btn btn-outline-primary floating-action-btn"
            title="Go to order history">
            click
        </a>
    @endif

    <style>
        .floating-action-btn {
            font-size: 16px;
            position: fixed;
            right: 11px;
            bottom: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }

        .floating-action-btn:hover,
        .floating-action-btn:focus-visible {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.28);
        }

        @media (max-width: 576px) {
            .floating-action-btn {
                right: 11px;
                bottom: 15px;
                padding: 8px 14px;
            }
        }
    </style>







    <section class="page-header container-fluid">
        <h3 class="fw-bold">CHECKOUT</h3>

        <div class="breadcrumb d-flex align-items-center gap-2">
            <a href="{{ url()->previous() }}" class="btn btn-dark text-white back ms-2 px-1 py-0" aria-label="Go back">
                <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back
            </a>

            <a href="{{ route('homepage.index') }}">
                <span class="small">Home</span>
            </a>

            <span>−</span>
            <span class="active">Checkout</span>
        </div>
    </section>

    {{-- login alert modal start here --}}
    <div class="modal fade" id="check_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="checkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable custom_modal_dialog mx-auto">
            <div class="modal-content">
                <div class="modal-header bg-secondary">
                    <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="text-center mt-1">
                    <h2 class="modal-heading" id="checkModalLabel">
                        Login Required
                    </h2>
                </div>
                <div class="modal-body custom_modal_body text-center">
                    <div class="mb-3 mt-3">
                        <i class="fas fa-user-lock text-danger" style="font-size: 50px;" aria-hidden="true"></i>
                    </div>
                    <h5 class="fw-bold">
                        You are not currently logged in!
                    </h5>
                    <span class="text-danger fw-bold">Warning:</span>
                    <small class="text-muted">
                        Please click the action to log in or registration.
                    </small>
                </div>
                <div class="modal-footer border-0 justify-content-end">
                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- login alert modal end here --}}

    {{-- Review Carefully Modal start here --}}
    <div class="modal fade" id="review_carefully_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="reviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable custom_modal_dialog mx-auto">
            <div class="modal-content">
                <div class="modal-header bg-secondary">
                    <button type="button" class="btn-close bg-danger" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="text-center mt-1">
                    <h2 class="modal-heading" id="reviewModalLabel">
                        Confirmation
                    </h2>
                </div>
                <div class="modal-body custom_modal_body text-center">
                    <div class="mb-3 fs-2 text-danger">
                        <i class="fa-regular fa-pen-to-square"></i>
                    </div>
                    <h5 class="fw-bold">
                        Please review your order carefully!
                    </h5>
                    <span class="text-danger fw-bold">Warning:</span>
                    <small class="text-muted">
                        Please review all details before submission. Checkout details cannot be modified after submission.
                    </small>
                </div>
                <div class="modal-footer border-0 justify-content-end gap-2">
                    <button type="submit" form="checkout-form" class="btn btn-outline-success">
                        Confirm
                    </button>

                    <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">
                        Check Again
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- Review Carefully Modal end here --}}

    {{-- billing modal start here --}}
    <div class="modal fade" id="billing_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="billingModalLabel" aria-hidden="true">
        <div style="max-width: 430px;" class="modal-dialog modal-dialog-centered modal-dialog-scrollable mx-auto">
            <div class="modal-content">
                <div class="modal-header bg-secondary">
                    <button type="button" class="btn-close bg-danger" id="billingClose" aria-label="Close"></button>
                </div>

                <div class="modal-body" id="billingModalBody">
                    <h2 class="h4 fw-bold text-center checkout-title m-0">Billing Address</h2>

                    <small class="d-block text-center maple-slide-bg text-warning my-2">
                        Shipping And Billing Addresses Are Completely Different.
                    </small>

                    <div class="position-relative mb-4">
                        <label for="billing_name"
                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                            Name <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="billing_name" id="billing_name" form="checkout-form"
                            class="form-control p-2" placeholder="Enter your name" value="{{ old('billing_name') }}"
                            maxlength="100" required>

                        <div class="invalid-feedback">
                            <small> @error('billing_name')
                                    {{ $message }}
                                @else
                                    Please enter your name.
                                @enderror
                            </small>
                        </div>
                    </div>

                    <div class="position-relative mb-4">
                        <label for="billing_phone"
                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                            Phone <span class="text-danger">*</span>
                        </label>

                        <input type="tel" name="billing_phone" id="billing_phone" form="checkout-form"
                            class="form-control p-2" placeholder="+8801XXXXXXXXX" value="{{ old('billing_phone') }}"
                            inputmode="tel" maxlength="20" pattern="^(\+?88)?01[3-9]\d{8}$" required>

                        <div class="invalid-feedback">
                            <small> @error('billing_phone')
                                    {{ $message }}
                                @else
                                    Please enter your phone number.
                                @enderror
                            </small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="position-relative mb-4">
                                <label for="billing_country"
                                    class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                    Country <span class="text-danger">*</span>
                                </label>

                                <select name="billing_country" id="billing_country" form="checkout-form"
                                    class="form-select p-2" required>
                                    <option value="BD" selected>Bangladesh</option>
                                </select>

                                <div class="invalid-feedback">
                                    <small> @error('billing_country')
                                            {{ $message }}
                                        @else
                                            Please select country.
                                        @enderror
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="position-relative mb-4">
                                <label for="billing_division"
                                    class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                    Division <span class="text-danger">*</span>
                                </label>

                                <select name="billing_division" id="billing_division" form="checkout-form"
                                    class="form-select p-2" required>
                                    <option value="" selected>Select division</option>
                                </select>

                                <div class="invalid-feedback">
                                    <small> @error('billing_division')
                                            {{ $message }}
                                        @else
                                            Please select division.
                                        @enderror
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="position-relative mb-4">
                                <label for="billing_district"
                                    class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                    District <span class="text-danger">*</span>
                                </label>

                                <select name="billing_district" id="billing_district" form="checkout-form"
                                    class="form-select p-2 bg-white" required>
                                    <option value="" selected>Select district</option>
                                </select>

                                <div class="invalid-feedback">
                                    <small> @error('billing_district')
                                            {{ $message }}
                                        @else
                                            Please select district.
                                        @enderror
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="position-relative mb-4">
                                <label for="billing_thana"
                                    class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                    Thana <span class="text-danger">*</span>
                                </label>

                                <select name="billing_thana" id="billing_thana" form="checkout-form"
                                    class="form-select p-2 bg-white" required>
                                    <option value="" selected>Select thana or upazila</option>
                                </select>

                                <div class="invalid-feedback">
                                    <small> @error('billing_thana')
                                            {{ $message }}
                                        @else
                                            Please select thana.
                                        @enderror
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="position-relative mb-4">
                                <label for="billing_area"
                                    class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                    Area <span class="text-danger">*</span>
                                </label>

                                <select name="billing_area" id="billing_area" form="checkout-form"
                                    class="form-select p-2 bg-white" required disabled>
                                    <option value="" selected>Select area</option>
                                </select>

                                <div class="invalid-feedback">
                                    <small> @error('billing_area')
                                            {{ $message }}
                                        @else
                                            Please select area.
                                        @enderror
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="position-relative mb-4">
                                <label for="billing_postal_code"
                                    class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                    Post Code <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="billing_postal_code" id="billing_postal_code"
                                    form="checkout-form" class="form-control p-2" placeholder="Postal code" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="position-relative mb-2">
                        <label for="billing_street_address"
                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                            Street Address <span class="text-danger">*</span>
                        </label>

                        <input type="text" name="billing_street_address" id="billing_street_address"
                            form="checkout-form" class="form-control p-2" placeholder="House number, road, building"
                            value="{{ old('billing_street_address') }}" maxlength="255" required>

                        <div class="invalid-feedback">
                            <small> @error('billing_street_address')
                                    {{ $message }}
                                @else
                                    Please enter street address.
                                @enderror
                            </small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 d-flex gap-3 justify-content-end">
                    <button type="button" class="btn btn-outline-success" id="billingOk">
                        OK
                    </button>

                    <button type="button" class="btn btn-outline-danger px-1" id="billingCancel">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
    {{-- billing modal end here --}}

    <main class="cart-container container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Please correct the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $sameChecked = session()->hasOldInput() ? old('billing_same_as_shipping') === '1' : true;
        @endphp

        <div class="row">
            <div class="col-12 col-lg-9">
                <form method="POST" action="{{ route('frontend.checkout.store') }}" id="checkout-form"
                    class="needs-validation" novalidate>

                    @csrf
                    <div class="row">
                        {{-- SHIPPING ADDRESS --}}
                        <div class="col-12 col-md-7">
                            <h2 class="h4 fw-bold text-center checkout-title">
                                Shipping Address
                            </h2>

                            <div class="d-flex justify-content-center gap-3 mb-2 small">
                                <div class="form-check">
                                    <input type="checkbox" name="billing_same_as_shipping" id="sameAddress"
                                        value="1" class="form-check-input border border-1 border-danger"
                                        {{ $sameChecked ? 'checked' : '' }}>

                                    <label for="sameAddress" class="form-check-label text-success">
                                        Same Billing Address
                                    </label>
                                </div>

                                <div class="form-check">
                                    <input type="checkbox" id="differentAddress"
                                        class="form-check-input border border-1 border-danger"
                                        {{ $sameChecked ? '' : 'checked' }}>

                                    <label for="differentAddress" class="form-check-label text-success">
                                        Different Billing Address
                                    </label>
                                </div>
                            </div>

                            <div class="position-relative mb-4">
                                <label for="name"
                                    class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                    Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" id="name" class="form-control p-2"
                                    placeholder="Enter your name" autocomplete="name"
                                    value="{{ old('name', auth()->user()?->name ?? '') }}" maxlength="100" required>

                                <div class="invalid-feedback">
                                    <small> @error('name')
                                            {{ $message }}
                                        @else
                                            Please enter your name.
                                        @enderror
                                    </small>
                                </div>
                            </div>

                            <div class="position-relative mb-4">
                                <label for="phone"
                                    class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                    Phone <span class="text-danger">*</span>
                                </label>

                                <input type="tel" name="phone" id="phone" class="form-control p-2"
                                    placeholder="+8801XXXXXXXXX" autocomplete="tel"
                                    value="{{ old('phone', auth()->user()?->phone ?? '') }}" inputmode="tel"
                                    maxlength="20" pattern="^(\+?88)?01[3-9]\d{8}$" required>

                                <div class="invalid-feedback">
                                    <small> @error('phone')
                                            {{ $message }}
                                        @else
                                            Please enter your phone number.
                                        @enderror
                                    </small>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="position-relative mb-4">
                                        <label for="country"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Country <span class="text-danger">*</span>
                                        </label>

                                        <select name="country" id="country" class="form-select p-2 bg-white"
                                            autocomplete="country" required>
                                            <option value="" disabled hidden
                                                {{ old('country') === 'BD' ? '' : 'selected' }}>
                                                Select country
                                            </option>
                                            <option value="BD" {{ old('country') === 'BD' ? 'selected' : '' }}>
                                                Bangladesh
                                            </option>
                                        </select>

                                        <div class="invalid-feedback">
                                            <small> @error('country')
                                                    {{ $message }}
                                                @else
                                                    Please select your country.
                                                @enderror
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="position-relative mb-4">
                                        <label for="division"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Division <span class="text-danger">*</span>
                                        </label>

                                        <select name="division" id="division" class="form-select p-2 bg-white"
                                            autocomplete="address-level1" required>
                                            <option value="" selected>Select division</option>
                                        </select>

                                        <div class="invalid-feedback">
                                            <small> @error('division')
                                                    {{ $message }}
                                                @else
                                                    Please select your division.
                                                @enderror
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="position-relative mb-4">
                                        <label for="district"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            District <span class="text-danger">*</span>
                                        </label>

                                        <select name="district" id="district" class="form-select p-2 bg-white" required>
                                            <option value="" selected>Select district</option>
                                        </select>

                                        <div class="invalid-feedback">
                                            <small> @error('district')
                                                    {{ $message }}
                                                @else
                                                    Please select your district.
                                                @enderror
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="position-relative mb-4">
                                        <label for="thana"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Thana <span class="text-danger">*</span>
                                        </label>

                                        <select name="thana" id="thana" class="form-select p-2 bg-white" required>
                                            <option value="" selected>Select thana or upazila</option>
                                        </select>

                                        <div class="invalid-feedback">
                                            <small> @error('thana')
                                                    {{ $message }}
                                                @else
                                                    Please select your thana or upazila.
                                                @enderror
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-12 col-md-6">
                                    <div class="position-relative mb-4">
                                        <label for="area"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Area <span class="text-danger">*</span>
                                        </label>

                                        <select name="area" id="area" class="form-select p-2 bg-white" required>
                                            <option value="" selected>Select area</option>
                                        </select>

                                        <div class="invalid-feedback">
                                            <small> @error('area')
                                                    {{ $message }}
                                                @else
                                                    Please select your area.
                                                @enderror
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="position-relative mb-4">
                                        <label for="postal_code"
                                            class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                            Post Code <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" name="postal_code" id="postal_code"
                                            class="form-control p-2" placeholder="Postal code" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="position-relative mb-4">
                                <label for="street_address"
                                    class="position-absolute top-0 start-0 translate-middle-y ms-3 px-2 bg-white small fw-bold z-1">
                                    Street Address <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="street_address" id="street_address" class="form-control p-2"
                                    placeholder="House number, road, building"
                                    value="{{ old('street_address', auth()->user()?->profile?->address ?? '') }}"
                                    autocomplete="address-line1" maxlength="255" required>

                                <div class="invalid-feedback">
                                    <small> @error('street_address')
                                            {{ $message }}
                                        @else
                                            Please enter your street address.
                                        @enderror
                                    </small>
                                </div>
                            </div>
                        </div>

                        {{-- payment method start here --}}
                        <div class="col-12 col-md-5">
                            <h2 class="h4 fw-bold text-center mb-2 checkout-title">Payment Method</h2>
                            <div class="marquee-wrap mb-1">
                                <p class="marquee-wrap marquee-text small text-success mb-0 pb-0">
                                    Please select your preferred payment method.
                                </p>
                            </div>

                            @php
                                $payments = [
                                    ['id' => 'bkash', 'name' => 'bKash', 'badge' => 'bKash', 'color' => 'danger'],
                                    [
                                        'id' => 'nagad',
                                        'name' => 'Nagad',
                                        'badge' => 'Nagad',
                                        'color' => 'warning text-dark',
                                    ],
                                    ['id' => 'rocket', 'name' => 'Rocket', 'badge' => 'Rocket', 'color' => 'primary'],
                                    [
                                        'id' => 'bank',
                                        'name' => 'Bank Transfer',
                                        'badge' => 'Bank',
                                        'color' => 'secondary',
                                    ],
                                    ['id' => 'stripe', 'name' => 'Stripe', 'badge' => '', 'color' => ''],
                                    [
                                        'id' => 'cash',
                                        'name' => 'Cash on Delivery',
                                        'badge' => 'Cash',
                                        'color' => 'success',
                                    ],
                                ];
                            @endphp

                            @foreach ($payments as $payment)
                                <div class="border rounded p-2 mb-3">
                                    <div class="form-check d-flex justify-content-between align-items-center">
                                        <div>
                                            <input class="form-check-input" type="radio" name="payment_method"
                                                id="payment_{{ $payment['id'] }}" value="{{ $payment['id'] }}"
                                                {{ old('payment_method') === $payment['id'] ? 'checked' : '' }} required>

                                            <label class="form-check-label ms-2" for="payment_{{ $payment['id'] }}">
                                                {{ $payment['name'] }}
                                            </label>
                                        </div>

                                        @if ($payment['id'] === 'stripe')
                                            <div>
                                                <span class="badge bg-primary p-2">VISA</span>
                                                <span class="badge bg-dark p-2">Mastercard</span>
                                            </div>
                                        @else
                                            <span class="badge bg-{{ $payment['color'] }} fs-6">
                                                {{ $payment['badge'] }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            @error('payment_method')
                                <div class="text-danger small mb-3">
                                    <small> {{ $message }}</small>
                                </div>
                            @enderror
                        </div>
                        {{-- payment method end here --}}
                    </div>
                </form>
            </div>

            <aside class="col-12 col-lg-3">
                <div class="card coupon-details border border-1 border-danger rounded-2 mt-3">
                    @include('frontend.carts.summary.cart_summary')

                    @if (Auth::check())
                        <button type="button" form="checkout-form" class="btn btn-success w-100 rounded-2 p-3"
                            data-bs-toggle="modal" data-bs-target="#review_carefully_modal">
                            Place Order
                        </button>
                    @else
                        <button type="button" class="btn btn-success w-100 rounded-2 p-3" data-bs-toggle="modal"
                            data-bs-target="#check_modal">
                            Place Order
                        </button>
                    @endif
                </div>
            </aside>
        </div>
    </main>
@endsection

@push('scripts')
    @php
        $oldShipping = [
            'country' => old('country'),
            'division' => old('division'),
            'district' => old('district'),
            'thana' => old('thana'),
            'area' => old('area'),
        ];

        $oldBilling = [
            'country' => old('billing_country'),
            'division' => old('billing_division'),
            'district' => old('billing_district'),
            'thana' => old('billing_thana'),
            'area' => old('billing_area'),
        ];
    @endphp

    <script>
        $(document).ready(function() {
            // try the local file first, then fall back to GitHub
            const DATA_URLS = [
                "{{ asset('data/bd_locations.json') }}",
                "https://raw.githubusercontent.com/HedaetShahriar/bangladesh-locations-dataset/main/data/bd_locations.json"
            ];

            const $form = $('#checkout-form');
            const $sameAddress = $('#sameAddress');
            const $differentAddress = $('#differentAddress');
            const $billingModal = $('#billing_modal');
            const $billingModalBody = $('#billingModalBody');
            const $billingSummary = $('#billingSummary');

            if (!$form.length || !$sameAddress.length || !$differentAddress.length || !$billingModal.length) {
                return;
            }

            // restore old values after a validation error
            const oldValues = {
                shipping: @json($oldShipping),
                billing: @json($oldBilling)
            };

            let locationData = null;
            let shippingManager = null;
            let billingManager = null;
            let billingConfirmed = false;
            let billingSnapshot = null;

            function showError(message) {
                if (window.toastr) {
                    toastr.error(message);
                } else {
                    console.error(message);
                }
            }

            /* ---------- select helpers ---------- */

            // empty + disable the select (inline style keeps the same color)
            function resetSelect($select, placeholder) {
                $select.empty();
                $select.append($('<option>', {
                    value: '',
                    text: placeholder
                }));
                $select.val('').prop('disabled', true);
            }

            function fillSelect($select, items, placeholder, selected = '') {
                resetSelect($select, placeholder);

                $.each(items || [], function(_, item) {
                    const text = item.bnName && item.name && item.bnName !== item.name ?
                        item.bnName + ' (' + item.name + ')' :
                        (item.bnName || item.name);

                    $select.append($('<option>', {
                        value: String(item.id),
                        text: text
                    }));
                });

                $select.prop('disabled', false);

                if (selected) {
                    $select.val(String(selected));
                    if ($select.val() === null) {
                        $select.val('');
                    }
                }
            }

            function findById(items, id) {
                return (items || []).find(function(item) {
                    return String(item.id) === String(id);
                });
            }

            /* ---------- location manager (shipping / billing) ---------- */

            function createLocationManager(prefix) {
                const $country = $('#' + prefix + 'country');
                const $division = $('#' + prefix + 'division');
                const $district = $('#' + prefix + 'district');
                const $thana = $('#' + prefix + 'thana');
                const $area = $('#' + prefix + 'area');
                const $postal = $('#' + prefix + 'postal_code');

                function currentDivision() {
                    return findById(locationData.divisions, $division.val());
                }

                function currentDistrict() {
                    return findById(currentDivision()?.districts, $district.val());
                }

                function currentThana() {
                    return findById(currentDistrict()?.upazilas, $thana.val());
                }

                const manager = {
                    loadDivisions(selected = '') {
                        fillSelect($division, locationData.divisions, 'Select division', selected);
                        manager.clearDistrict();
                    },

                    clearDistrict() {
                        resetSelect($district, 'Select district');
                        manager.clearThana();
                    },

                    clearThana() {
                        resetSelect($thana, 'Select thana or upazila');
                        manager.clearArea();
                    },

                    clearArea() {
                        resetSelect($area, 'Select area');
                        $postal.val('');
                    },

                    loadDistricts(selected = '') {
                        manager.clearDistrict();
                        const division = currentDivision();
                        if (!division) return;

                        fillSelect($district, division.districts, 'Select district', selected);
                    },

                    loadThanas(selected = '') {
                        manager.clearThana();
                        const district = currentDistrict();
                        if (!district) return;

                        fillSelect($thana, district.upazilas, 'Select thana or upazila', selected);
                    },

                    loadAreas(selected = '') {
                        manager.clearArea();
                        const thana = currentThana();
                        if (!thana) return;

                        fillSelect($area, thana.areas, 'Select area', selected);
                    },

                    updatePostal() {
                        const area = findById(currentThana()?.areas, $area.val());
                        $postal.val(area?.postalCode || '');
                    },

                    setValues(values = {}) {
                        $country.val(values.country || 'BD');
                        manager.loadDivisions(values.division);
                        if (!$division.val()) return;

                        manager.loadDistricts(values.district);
                        if (!$district.val()) return;

                        manager.loadThanas(values.thana);
                        if (!$thana.val()) return;

                        manager.loadAreas(values.area);
                        if (!$area.val()) return;

                        manager.updatePostal();
                    },

                    initialize() {
                        manager.loadDivisions();

                        $country.on('change', function() {
                            if ($(this).val() === 'BD') {
                                manager.loadDivisions();
                            } else {
                                resetSelect($division, 'Select division');
                                manager.clearDistrict();
                            }
                        });

                        $division.on('change', function() {
                            manager.loadDistricts();
                        });

                        $district.on('change', function() {
                            manager.loadThanas();
                        });

                        $thana.on('change', function() {
                            manager.loadAreas();
                        });

                        $area.on('change', function() {
                            manager.updatePostal();
                        });
                    }
                };

                return manager;
            }

            /* ---------- read / write a whole address ---------- */

            // prefix: '' = shipping, 'billing_' = billing
            function readAddress(prefix) {
                return {
                    name: $('#' + prefix + 'name').val() || '',
                    phone: $('#' + prefix + 'phone').val() || '',
                    street_address: $('#' + prefix + 'street_address').val() || '',
                    country: $('#' + prefix + 'country').val() || 'BD',
                    division: $('#' + prefix + 'division').val() || '',
                    district: $('#' + prefix + 'district').val() || '',
                    thana: $('#' + prefix + 'thana').val() || '',
                    area: $('#' + prefix + 'area').val() || ''
                };
            }

            function writeAddress(prefix, manager, data) {
                $('#' + prefix + 'name').val(data.name);
                $('#' + prefix + 'phone').val(data.phone);
                $('#' + prefix + 'street_address').val(data.street_address);

                manager.setValues({
                    country: data.country,
                    division: data.division,
                    district: data.district,
                    thana: data.thana,
                    area: data.area
                });
            }

            function copyShippingToBilling() {
                if (!billingManager) return;
                writeAddress('billing_', billingManager, readAddress(''));
            }

            function clearBillingAddress() {
                if (!billingManager) return;
                writeAddress('billing_', billingManager, {
                    name: '',
                    phone: '',
                    street_address: '',
                    country: 'BD',
                    division: '',
                    district: '',
                    thana: '',
                    area: ''
                });
            }

            /* ---------- billing modal helpers ---------- */

            function getBillingModal() {
                if (!window.bootstrap) {
                    showError('Bootstrap JS is not loaded.');
                    return null;
                }
                return bootstrap.Modal.getOrCreateInstance($billingModal[0]);
            }

            function openBillingModal() {
                billingSnapshot = billingConfirmed ? readAddress('billing_') : null;
                const modal = getBillingModal();
                if (modal) modal.show();
            }

            function hideBillingModal() {
                const modal = getBillingModal();
                if (modal) modal.hide();
            }

            // disabled selects skip validation, so enable them temporarily
            function firstInvalidBilling() {
                const $disabled = $billingModal.find('select:disabled').prop('disabled', false);
                let invalid = null;

                $billingModal.find('input, select').each(function() {
                    if (!this.checkValidity()) {
                        invalid = this;
                        return false;
                    }
                });

                $disabled.prop('disabled', true);
                return invalid;
            }

            function selectedText(id) {
                const $select = $('#' + id);
                return $select.val() ? $.trim($select.find('option:selected').text()) : '';
            }

            function updateBillingSummary() {
                const parts = [
                    $.trim($('#billing_street_address').val()),
                    selectedText('billing_area'),
                    selectedText('billing_thana'),
                    selectedText('billing_district'),
                    selectedText('billing_division')
                ].filter(Boolean);

                $('#billingSummaryName').text($('#billing_name').val());
                $('#billingSummaryPhone').text($('#billing_phone').val());
                $('#billingSummaryAddress').text(parts.join(', '));
                $billingSummary.removeClass('d-none');
            }

            /* ---------- same / different mode ---------- */

            function setMode(mode) {
                $sameAddress.prop('checked', mode === 'same');
                $differentAddress.prop('checked', mode === 'different');
            }

            function applySame() {
                setMode('same');
                billingConfirmed = false;
                billingSnapshot = null;
                $billingSummary.addClass('d-none');
                $billingModalBody.removeClass('was-validated');
                hideBillingModal();
                copyShippingToBilling();
            }

            function applyDifferent() {
                setMode('different');
                billingConfirmed = false;
                billingSnapshot = null;
                $billingSummary.addClass('d-none');
                $billingModalBody.removeClass('was-validated');
                clearBillingAddress();
                openBillingModal();
            }

            function cancelBilling() {
                if (billingConfirmed && billingSnapshot) {
                    // editing was cancelled: restore the confirmed address
                    writeAddress('billing_', billingManager, billingSnapshot);
                    updateBillingSummary();
                    hideBillingModal();
                } else {
                    // nothing was confirmed yet: go back to "same as shipping"
                    applySame();
                }
            }

            function bindBillingEvents() {
                $sameAddress.on('change', function() {
                    if (this.checked) {
                        applySame();
                    } else {
                        applyDifferent();
                    }
                });

                $differentAddress.on('change', function() {
                    if (this.checked) {
                        applyDifferent();
                    } else {
                        applySame();
                    }
                });

                $('#editBilling').on('click', openBillingModal);
                $('#billingCancel').on('click', cancelBilling);
                $('#billingClose').on('click', cancelBilling);

                $('#billingOk').on('click', function() {
                    $billingModalBody.addClass('was-validated');

                    const invalid = firstInvalidBilling();
                    if (invalid) {
                        if (!invalid.disabled) {
                            invalid.focus();
                        }
                        return;
                    }

                    billingConfirmed = true;
                    updateBillingSummary();
                    hideBillingModal();
                });

                // safety: if "same" was selected while the modal was opening
                $billingModal[0].addEventListener('shown.bs.modal', function() {
                    if ($sameAddress.is(':checked')) {
                        hideBillingModal();
                    }
                });
            }

            // shipping change -> billing sync (only in "same" mode)
            function bindShippingSync() {
                ['name', 'phone', 'street_address'].forEach(function(field) {
                    $('#' + field).on('input', function() {
                        if ($sameAddress.is(':checked')) {
                            $('#billing_' + field).val($(this).val());
                        }
                    });
                });

                ['country', 'division', 'district', 'thana', 'area'].forEach(function(field) {
                    $('#' + field).on('change', function() {
                        if ($sameAddress.is(':checked')) {
                            copyShippingToBilling();
                        }
                    });
                });
            }

            /* ---------- init ---------- */

            function initLocations() {
                shippingManager = createLocationManager('');
                billingManager = createLocationManager('billing_');
                shippingManager.initialize();
                billingManager.initialize();

                // restore old shipping values after validation error
                if (oldValues.shipping.division) {
                    shippingManager.setValues(oldValues.shipping);
                }

                bindShippingSync();
                bindBillingEvents();

                if ($sameAddress.is(':checked')) {
                    setMode('same');
                    copyShippingToBilling();
                } else {
                    setMode('different');

                    // restore old billing values after validation error
                    if (oldValues.billing.division) {
                        billingManager.setValues(oldValues.billing);
                    }

                    if (firstInvalidBilling()) {
                        openBillingModal();
                    } else {
                        billingConfirmed = true;
                        updateBillingSummary();
                    }
                }
            }

            // load data from the first working source
            function fetchLocationData(urls, index = 0) {
                if (index >= urls.length) {
                    return Promise.reject(new Error('All data sources failed.'));
                }

                return fetch(urls[index], {
                        method: 'GET',
                        credentials: 'omit',
                        cache: 'force-cache'
                    })
                    .then(function(response) {
                        if (!response.ok) {
                            throw new Error('HTTP Error: ' + response.status);
                        }
                        return response.json();
                    })
                    .then(function(data) {
                        if (!data || !Array.isArray(data.divisions)) {
                            throw new Error('Invalid Bangladesh location data.');
                        }
                        return data;
                    })
                    .catch(function(error) {
                        console.warn('Location source failed:', urls[index], error);
                        return fetchLocationData(urls, index + 1);
                    });
            }

            fetchLocationData(DATA_URLS)
                .then(function(data) {
                    locationData = data;

                    try {
                        initLocations();
                    } catch (error) {
                        console.error(error);
                        showError('Location form setup error: ' + error.message);
                    }
                })
                .catch(function(error) {
                    console.error(error);
                    showError(
                        'Failed to load Bangladesh location data. Please check your internet connection.');
                });

            /* ---------- submit ---------- */

            $form.on('submit', function(event) {
                const isSame = $sameAddress.is(':checked');

                if (isSame && billingManager) {
                    copyShippingToBilling();
                }

                // modal fields belong to the form via the form attribute
                const controls = Array.from(this.elements);

                // disabled selects skip validation, so enable them temporarily
                const $disabled = $(controls).filter('select:disabled').prop('disabled', false);

                const firstInvalid = controls.find(function(el) {
                    return el.willValidate && typeof el.checkValidity === 'function' && !el
                        .checkValidity();
                });

                $disabled.prop('disabled', true);

                $(this).addClass('was-validated');
                if (!isSame) {
                    $billingModalBody.addClass('was-validated');
                }

                if (firstInvalid) {
                    event.preventDefault();
                    event.stopPropagation();

                    // open the modal only when the first problem is inside it
                    if (!isSame && $(firstInvalid).closest('#billing_modal').length) {
                        openBillingModal();
                    }
                }
            });
        });
    </script>
@endpush
