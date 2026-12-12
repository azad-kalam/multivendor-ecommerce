<div class="card-header p-1 border-0">
    <form action="{{ route('frontend.carts.apply-coupon') }}" method="POST" id="coupon-form" novalidate>
        @csrf

        <div class="d-flex gap-1 mb-1 w-100">
            <label for="coupon_code" class="visually-hidden">Coupon code</label>
            <input type="text" name="coupon_code" id="coupon_code" maxlength="30" value="{{ old('coupon_code') }}"
                autocomplete="off" class="form-control @error('coupon_code') is-invalid @enderror"
                placeholder="Enter coupon code" required>

            <button type="submit" id="applyCoupon" class="btn btn-outline-success text-nowrap px-1">
                Apply Code
            </button>
        </div>

        @php
            $couponCode = session('coupon_code');
        @endphp

        <div id="appliedCouponContainer">
            @if (!empty($couponCode))
                {{-- <div class="coupon-applied d-flex justify-content-between align-items-center p-1 border rounded">
                    <div>
                        <i class="fa-solid fa-ticket text-success" aria-hidden="true"></i>
                        <span>Applied:</span>
                        <small class="text-success fw-bold">
                            {{ \Illuminate\Support\Str::limit($couponCode, 13, '...') }}
                        </small>
                    </div>

                    <button type="button" id="remove-coupon" class="btn btn-sm btn-outline-danger">
                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                        Remove
                    </button>
                </div> --}}


                <div class="coupon-applied d-flex justify-content-between align-items-center gap-1">
                    <div class="d-flex align-items-center gap-1 border rounded px-2 py-1 flex-grow-1">
                        <i class="fa-solid fa-ticket text-success" aria-hidden="true"></i>
                        <span>Applied:</span>
                        <small class="text-success fw-bold">
                            {{ \Illuminate\Support\Str::limit($couponCode, 13, '...') }}
                        </small>
                    </div>

                    <button type="button" id="remove-coupon" class="btn py-1 btn-sm btn-outline-danger text-nowrap">
                        <i class="fa-solid fa-trash me-1" aria-hidden="true"></i>
                        Remove
                    </button>
                </div>
            @endif
        </div>

        <div id="couponError" class="coupon-error text-danger" role="alert">
            @error('coupon_code')
                {{ $message }}
            @enderror
        </div>
    </form>
</div>

<div class="card-body mt-2">
    <h5 class="card-title p-2 summary-title">CART SUMMARY</h5>
    <div id="cartSummaryBody"></div>
</div>

@push('scripts')
    <script>
        $(document).on('submit', '#coupon-form', function(e) {
            e.preventDefault();

            const button = $('#applyCoupon');
            const code = $('#coupon_code').val().trim();

            if (!code) {
                toastr.error('Please enter coupon code.');
                return;
            }

            button.prop('disabled', true);

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: {
                    coupon_code: code
                },
                success: function(response) {
                    if (response.status) {
                        $('#cartItemsBody').html(response.cart_table);
                        $('#cartSummaryBody').html(response.cart_summary);
                        $('#appliedCouponContainer').html(response.applied_coupon);
                        $('#couponError').empty();
                        $('#coupon_code').removeClass('is-invalid').val('');
                        toastr.success(response.message);
                    }
                },
                error: function(xhr) {
                    const json = xhr.responseJSON || {};
                    const message = (json.errors && json.errors.coupon_code && json.errors.coupon_code[
                            0]) ||
                        json.message ||
                        'Unable to apply coupon.';
                    toastr.error(message);
                },
                complete: function() {
                    button.prop('disabled', false);
                }
            });
        });

        $(document).on('click', '#remove-coupon', function() {
            const button = $(this);
            button.prop('disabled', true);

            $.ajax({
                url: "{{ route('frontend.carts.remove-coupon') }}",
                type: 'POST',
                success: function(response) {
                    if (response.status) {
                        $('#cartItemsBody').html(response.cart_table);
                        $('#cartSummaryBody').html(response.cart_summary);
                        $('#appliedCouponContainer').empty();
                        $('#couponError').empty();
                        $('#coupon_code').removeClass('is-invalid').val('');
                        toastr.success(response.message);
                    }
                },
                error: function(xhr) {
                    toastr.error(
                        (xhr.responseJSON && xhr.responseJSON.message) || 'Unable to remove coupon.'
                    );
                },
                complete: function() {
                    button.prop('disabled', false);
                }
            });
        });
    </script>
@endpush
