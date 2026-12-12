<div class="d-flex justify-content-end mb-2">
    <a class="btn btn-sm btn-outline-warning" data-bs-toggle="collapse" href="#couponCollapse">
        More Details ...
    </a>
</div>
<div class="row collapse" id="couponCollapse">
    <div class="col-12">
        <div class="card overflow-auto" style="scrollbar-width: thin">
            <table class="table table-bordered table-hover table-striped data-table text-sm text-nowrap align-middle">
                <thead class="border border-1 border-dark text-center">
                    <tr>
                        <th>serial</th>
                        <th>Coupon <span class="badge bg-secondary">id</span></th>
                        <th>Coupon <span class="badge bg-secondary">used</span></th>
                        <th>Usage Limit <span class="badge bg-secondary">single user</span></th>
                        <th>Usage Limit <span class="badge bg-secondary">all users</span></th>
                        <th>Minimum <span class="badge bg-secondary">quantity</span></th>
                        <th>Maximum <span class="badge bg-secondary">quantity</span></th>
                        <th>Minimum <span class="badge bg-secondary">cart value</span></th>
                        <th>Maximum <span class="badge bg-secondary">cart value</span></th>
                        <th>Expire <span class="badge bg-secondary">at</span></th>
                        <th>Created <span class="badge bg-secondary">at</span></th>
                        <th>Updated <span class="badge bg-secondary">at</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($coupons as $coupon)
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $coupon->id }}</td>
                            <td>{{ $coupon->used_count }}</td>
                            <td>{{ $coupon->usage_limit_per_user }}</td>
                            <td>{{ $coupon->total_usage_limit }}</td>
                            <td>{{ $coupon->min_quantity ?? 'N/A' }}</td>
                            <td>
                                {{ $coupon->max_quantity ?? 'N/A' }}</td>
                            <td>
                                {{ $coupon->min_cart_value !== null ? number_format($coupon->min_cart_value, 2) : 'N/A' }}
                            </td>
                            <td>
                                {{ $coupon->max_cart_value !== null ? number_format($coupon->max_cart_value, 2) : 'N/A' }}
                            </td>
                            <td>
                                @if ($coupon->expire_at)
                                    {{ $coupon->expire_at->format('d M Y') }}
                                @else
                                    <span class="text-danger">Not available</span>
                                @endif
                            </td>

                            <td>
                                {{ $coupon->created_at->format('d M Y, h:i A') }}
                            </td>

                            <td>
                                @if ($coupon->created_at->equalTo($coupon->updated_at))
                                    <span class="text-danger">Data not updated yet.</span>
                                @else
                                    <span>{{ $coupon->updated_at->format('d M Y, h:i A') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="text-center">
                            <td colspan="10" class="text-muted">No coupons found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="table-responsive" style="scrollbar-width: thin">
            <table class="table table-bordered table-hover table-data text-sm-nowrap align-middle">
                <thead id="table-head" class="border border-1 border-dark text-center">
                    <tr>
                        <th>serial</th>
                        <th>Coupon <span class="badge bg-secondary">id</span></th>
                        <th>Coupon <span class="badge bg-secondary">code</span></th>
                        <th>Coupon <span class="badge bg-secondary">name</span></th>
                        <th>Coupon <span class="badge bg-secondary">description</span></th>
                        <th>Discount <span class="badge bg-secondary">type</span></th>
                        <th>Discount <span class="badge bg-secondary">value</span></th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($coupons as $coupon)
                        <tr class="text-center">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $coupon->id }}</td>
                            <td>{{ $coupon->coupon_code }}</td>
                            <td>{{ $coupon->coupon_name }}</td>
                            <td>{{ $coupon->description }}</td>
                            <td>{{ $coupon->discount_type }}</td>
                            <td>{{ number_format($coupon->discount_value, 2) }}</td>

                            <td>
                                <form action="{{ route('admin.coupon.status', $coupon->id) }}" method="POST">
                                    @csrf

                                    @if ($coupon->status == 1)
                                        <button type="submit" class="btn btn-outline-success px-2 py-1">
                                            Active
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-outline-danger p-1">
                                            Inactive
                                        </button>
                                    @endif
                                </form>
                            </td>

                            <td class="text-center text-md-start text-lg-center">
                                <a href="{{ route('admin.coupons.CRUD.edit', $coupon->id) }}">
                                    <button class="btn btn-warning btn-outline-info px-1 py-0 my-2 mx-md-1">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </button>
                                </a>

                                <button type="button" class="btn btn-outline-danger px-1 py-0 ms-2 deleteBtn"
                                    data-url="{{ route('admin.coupons.CRUD.destroy', $coupon->id) }}"
                                    onclick="openGlobalDeleteModal(this)" title="Delete coupon">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr class="text-center">
                            <td colspan="9" class="text-danger">No coupons found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-end mx-1">
                {{ $coupons->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
</div>
