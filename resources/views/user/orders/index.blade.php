{{-- @extends('layouts.master_layout', ['title' => 'order-details'])

@section('content')
    @include('inc.headers.global.global_header')
    <section class="page-header container-fluid">
        <h3 class="fw-bold">ORDER DETAILS</h3>
        <nav class="breadcrumb d-flex align-items-center gap-2" aria-label="Breadcrumb">
            <a href="{{ url()->previous() }}" class="btn btn-dark text-white back ms-2 px-1 py-0" aria-label="Go back">
                <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i>
                Back
            </a>
            <a href="{{ route('homepage.index') }}">
                <span class="small">Home</span>
            </a>

            <span aria-hidden="true">−</span>
            <span class="active" aria-current="page">Order Details</span>
        </nav>
    </section>
@endsection --}}




@extends('layouts.master_layout', ['title' => 'my-orders'])

@section('content')

    @include('inc.headers.global.global_header')

    <section class="page-header container-fluid">
        <h3 class="fw-bold">MY ORDERS</h3>

        <div class="breadcrumb d-flex align-items-center gap-2">
            <a href="{{ url()->previous() }}" class="btn btn-dark text-white px-2 py-1">
                <i class="fa-solid fa-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('homepage.index') }}">
                <span class="small">Home</span>
            </a>

            <span>−</span>
            <span class="active">My Orders</span>
        </div>
    </section>

    <section class="container-fluid py-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Order History</h5>
            </div>

            <div class="card-body">

                @if ($orders->isEmpty())
                    <div class="text-center py-5">
                        <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>

                        <h5>No Orders Found</h5>

                        <p class="text-muted">
                            You haven't placed any orders yet.
                        </p>

                        <a href="{{ route('homepage.index') }}" class="btn btn-dark">
                            Continue Shopping
                        </a>
                    </div>
                @else
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Order Number</th>
                                    <th>Date</th>
                                    <th>Subtotal</th>
                                    <th>Discount</th>
                                    <th>Total</th>
                                    <th>Order Status</th>
                                    <th>Payment Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($orders as $key => $order)
                                    <tr>
                                        <td>
                                            {{ $orders->firstItem() + $key }}
                                        </td>

                                        <td class="fw-semibold">
                                            {{ $order->order_number }}
                                        </td>

                                        <td>
                                            {{ $order->created_at?->format('d M Y') }}
                                        </td>

                                        <td>
                                            ৳{{ number_format($order->subtotal, 2) }}
                                        </td>

                                        <td>
                                            ৳{{ number_format(($order->product_discount ?? 0) + ($order->coupon_discount ?? 0), 2) }}
                                        </td>

                                        <td class="fw-bold">
                                            ৳{{ number_format($order->total_amount, 2) }}
                                        </td>

                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ ucfirst($order->order_status) }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($order->transaction)
                                                <span
                                                    class="badge {{ $order->transaction->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                    {{ ucfirst($order->transaction->payment_status) }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Unpaid
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{-- <a href="{{ route('user.orders.show', $order->id) }}"
                                                class="btn btn-sm btn-dark" aria-label="View order details">
                                                <i class="fa-solid fa-eye"></i>
                                                View
                                            </a> --}}
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                        <small class="text-muted">
                            Showing {{ $orders->firstItem() }} to
                            {{ $orders->lastItem() }} of
                            {{ $orders->total() }} orders
                        </small>

                        {{ $orders->links() }}

                    </div>
                @endif

            </div>
        </div>

    </section>

@endsection
