@extends('layouts.master_layout', ['title' => 'Thank You'])

@section('content')
    @include('inc.headers.global.global_header')

    <main>
        <div class="container mt-5 pt-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card rounded-3 pt-4 px-4">
                        <div class="card-header bg-transparent border-0 text-center">
                            <i class="fa-solid fa-circle-check text-success mb-3 fs-1" aria-hidden="true"></i>
                            <h4 class="fw-bold text-dark mb-3">Thank you for your order confirmation!</h4>
                            <p class="small text-muted mb-3">
                                Your order has been successfully placed. We will process your order promptly.
                                Below are the brief details of your order.
                            </p>
                        </div>

                        <div class="card-body border-0 mb-3">
                            <h5 class="text-dark fw-bold text-center mb-3">Order Details</h5>
                            <div class="row">
                                <ul class="col-7 list-unstyled mb-0">
                                    <li class="py-2 ms-4"><strong>Order Number:</strong></li>
                                    <li class="py-2 ms-4"><strong>Order Status:</strong></li>
                                    <li class="py-2 ms-4"><strong>Total Amount:</strong></li>
                                </ul>
                                <ul class="col-5 list-unstyled text-start mb-0">
                                    <li class="py-2">{{ $order->order_number }}</li>
                                    <li class="py-2">{{ ucfirst($order->order_status) }}</li>
                                    <li class="py-2">{{ number_format($order->total_amount, 2) }}</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card-footer bg-transparent border-0 d-flex justify-content-center gap-5">
                            <a href="{{ route('homepage.index') }}" class="btn btn-outline-primary">
                                Continue Shopping
                            </a>
                            <a href="{{ route('user.orders.index') }}" class="btn btn-outline-primary">
                                Order History
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
