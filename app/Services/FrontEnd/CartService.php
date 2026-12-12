<?php

namespace App\Services\FrontEnd;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use RuntimeException;
use Throwable;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Product;
use App\Models\ProductVariant;

class CartService
{
    public function index_cart(): array
    {
        $userId = Auth::id();
        $sessionId = null;

        if (!$userId) {
            $sessionId = Session::get('session_id');

            if (!$sessionId) {
                $sessionId = Session::getId();
                Session::put('session_id', $sessionId);
            }
        }

        $cartQuery = Cart::query()->with([
            'product',
            'variant.images',
            'variant.color',
            'variant.size',
        ]);

        if ($userId) {
            $cartQuery->where('user_id', $userId);
        } else {
            $cartQuery->where('session_id', $sessionId);
        }

        $cartRows = $cartQuery->orderBy('id', 'asc')->get();

        $items = [];
        $subtotal = 0;
        $productDiscount = 0;
        $couponDiscount = 0;
        $couponMessage = null;
        $couponCode = Session::get('coupon_code');

        foreach ($cartRows as $cartRow) {
            $product = $cartRow->product;
            $variant = $cartRow->variant;
            if (!$product || !$variant) {
                continue;
            }
            $productQuantity = (int) $cartRow->product_quantity;

            if ($productQuantity < 1) {
                report(new RuntimeException("Invalid cart quantity. Cart ID: {$cartRow->id}"));
                continue;
            }

            $priceData = $this->getVariantPrice($variant);
            $regularPrice = (float) $priceData['regular_price'];
            $sellingPrice = (float) $priceData['selling_price'];
            $discountValue = (float) $priceData['discount_value'];

            $itemPrice = round($regularPrice * $productQuantity, 2);
            $itemDiscount = round($discountValue * $productQuantity, 2);
            $itemTotal = round($sellingPrice * $productQuantity, 2);
            $subtotal += $itemPrice;
            $productDiscount += $itemDiscount;
            $image = $variant->images->first()?->public_path;

            $items[] = [
                'id' => $cartRow->id,
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'image' => $image,
                'product_name' => $product->name,
                'color_name' => $variant->color?->name,
                'size_name' => $variant->size?->name,
                'product_quantity' => $productQuantity,
                'item_price' => $itemPrice,
                'item_discount' => $itemDiscount,
                'item_total' => $itemTotal,
            ];
        }

        $subtotal = round($subtotal, 2);
        $productDiscount = round($productDiscount, 2);
        if (!empty($couponCode) && !empty($items)) {
            $couponData = $this->apply_coupon($couponCode, $subtotal, $productDiscount);
            if ($couponData['status']) {
                $couponDiscount = $couponData['coupon_discount'];
                $couponMessage = $couponData['message'];
            } else {
                Session::forget('coupon_code');
                $couponCode = null;
                $couponMessage = $couponData['message'];
            }
        } elseif (!empty($couponCode)) {
            Session::forget('coupon_code');
            $couponCode = null;
        }
        $summary = cart_summary($subtotal, $productDiscount, $couponDiscount);

        return
            [
                'items' => $items,
                'coupon_code' => $couponCode,
                'coupon_message' => $couponMessage,
                'subtotal' => $summary['subtotal'],
                'product_discount' => $summary['product_discount'],
                'coupon_discount' => $summary['coupon_discount'],
                'grand_total' => $summary['grand_total'],
            ];
    }

    public function create_cart(array $data): array
    {
        $productId = (int) $data['product_id'];
        $variantId = (int) $data['product_variant_id'];
        $quantity = (int) $data['product_quantity'];

        if ($quantity < 1) {
            return [
                'status' => false,
                'message' => 'Minimum quantity must be 1.',
                'cart' => null,
            ];
        }

        $userId = Auth::id();
        $sessionId = null;

        if (!$userId) {
            $sessionId = Session::get('session_id');

            if (!$sessionId) {
                $sessionId = Session::getId();
                Session::put('session_id', $sessionId);
            }
        }

        try {
            $result = DB::transaction(function () use ($productId, $variantId, $quantity, $userId, $sessionId) {
                $product = Product::query()
                    ->whereKey($productId)
                    ->where('status', 1)
                    ->first();

                if (!$product) {
                    return [
                        'status' => false,
                        'message' => 'Product is not available.',
                        'cart' => null,
                    ];
                }

                $variant = ProductVariant::query()
                    ->whereKey($variantId)
                    ->where('product_id', $productId)
                    ->lockForUpdate()
                    ->first();

                if (!$variant) {
                    return [
                        'status' => false,
                        'message' => 'Variant was not found.',
                        'cart' => null,
                    ];
                }

                if ($variant->stock_status !== 'in_stock') {
                    return [
                        'status' => false,
                        'message' => 'Product variant is out of stock.',
                        'cart' => null,
                    ];
                }

                $cartQuery = Cart::query()
                    ->where('product_id', $productId)
                    ->where('product_variant_id', $variantId);

                if ($userId) {

                    $cartQuery->where('user_id', $userId);
                } else {

                    $cartQuery->where('session_id', $sessionId);
                }

                $existingCart = $cartQuery
                    ->lockForUpdate()
                    ->first();

                if ($existingCart) {
                    return [
                        'status' => false,
                        'message' => 'Product already exists in cart.',
                        'cart' => null,
                    ];
                }

                if ($variant->manage_stock && $quantity > (int) $variant->stock_quantity) {
                    return [
                        'status' => false,
                        'message' => "Maximum quantity is available {$variant->stock_quantity}.",
                        'cart' => null,
                    ];
                }

                $cart = Cart::create([
                    'user_id' => $userId,
                    'session_id' => $userId ? null : $sessionId,
                    'product_id' => $productId,
                    'product_variant_id' => $variantId,
                    'product_quantity' => $quantity,
                ]);

                return [
                    'status' => true,
                    'message' => 'Product added to cart successfully.',
                    'cart' => $cart,
                ];
            }, 3);

            $result['cart_item_quantity'] = cart_item_quantity();

            return $result;
        } catch (Throwable $error) {
            report($error);
            return [
                'status' => false,
                'message' => 'Unable to add product to cart. Please try again.',
                'cart_item_quantity' => cart_item_quantity(),
                'cart' => null,
            ];
        }
    }

    public function update_cart(int $cartId, int $product_quantity): array
    {
        $userId = Auth::id();
        $sessionId = null;

        if (!$userId) {
            $sessionId = Session::get('session_id');

            if (!$sessionId) {
                $sessionId = Session::getId();
                Session::put('session_id', $sessionId);
            }
        }

        $cartRow = Cart::query()
            ->where('id', $cartId)
            ->when($userId, function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->when(!$userId, function ($query) use ($sessionId) {
                $query->where('session_id', $sessionId);
            })
            ->first();

        if (!$cartRow) {
            return [
                'status' => false,
                'message' => 'Cart item not found.',
            ];
        }

        if ($product_quantity < 1) {
            return [
                'status' => false,
                'message' => 'Minimum quantity must be 1.',
            ];
        }
        $variant = ProductVariant::query()
            ->where('id', $cartRow->product_variant_id)
            ->first();

        if (!$variant) {
            return [
                'status' => false,
                'message' => 'Product variant not found.',
            ];
        }
        if ($variant->stock_status !== 'in_stock') {
            return [
                'status' => false,
                'message' => 'Product variant is out of stock.',
            ];
        }
        if ($variant->manage_stock && $product_quantity > (int) $variant->stock_quantity) {
            return [
                'status' => false,
                'message' => "Maximum quantity is available {$variant->stock_quantity}.",
            ];
        }

        $cartRow->product_quantity = $product_quantity;
        $cartRow->save();
        return [
            'status' => true,
            'message' => 'Cart item updated successfully.',
        ];
    }

    public function delete_cart(int $cartId): array
    {
        $cartQuery = Cart::where('id', $cartId);

        $authenticatedUser = Auth::check();

        if ($authenticatedUser) {
            $authId = Auth::id();

            $cartQuery->where('user_id', $authId);
        } else {
            $sessionId = Session::get('session_id');

            if (!$sessionId) {
                $sessionId = Session::getId();
                Session::put('session_id', $sessionId);
            }

            $cartQuery->where('session_id', $sessionId);
        }

        $cart = $cartQuery->first();

        if (!$cart) {
            return [
                'status' => false,
                'message' => 'Cart item not found.',
            ];
        }

        $cart->delete();

        return [
            'status' => true,
            'message' => 'Cart item deleted successfully.',
        ];
    }

    public function getVariantPrice(ProductVariant $variant): array
    {
        $regularPrice = (float) $variant->regular_price;
        $discountType = $variant->discount_type;
        $discountValue = (float) $variant->discount_value;

        $now = now();
        $discountStarted = !$variant->discount_start || $now->gte($variant->discount_start);
        $discountNotExpired = !$variant->discount_end || $now->lte($variant->discount_end);
        $discountActive = $discountStarted && $discountNotExpired;
        $discount = 0;

        if ($discountActive) {
            if ($discountType === 'fixed') {
                $discount = $discountValue;
            } elseif ($discountType === 'percent') {
                $discount = ($regularPrice * $discountValue) / 100;
            }
        }

        $discount = min($regularPrice, $discount);
        $sellingPrice = $regularPrice - $discount;

        return [
            'regular_price' => round($regularPrice, 2),
            'selling_price' => round($sellingPrice, 2),
            'discount_value' => round($discount, 2),
        ];
    }

    public function apply_coupon(string $couponCode, float $subtotal, float $productDiscount, bool $lockForUpdate = false): array
    {
        $couponCode = trim($couponCode);

        if ($subtotal < 0 || $productDiscount < 0 || !is_finite($subtotal) || !is_finite($productDiscount)) {
            return [
                'status' => false,
                'message' => 'Invalid cart information.'
            ];
        }
        $couponQuery = Coupon::query()->where('coupon_code', $couponCode);
        if ($lockForUpdate) {
            $couponQuery->lockForUpdate();
        }
        $coupon = $couponQuery->first();

        if (!$coupon) {
            return [
                'status' => false,
                'message' => 'Invalid coupon code.'
            ];
        }
        if ($coupon->status == 0) {
            return [
                'status' => false,
                'message' => 'Inactive coupon code.'
            ];
        }
        if ($coupon->expire_at && now()->greaterThanOrEqualTo($coupon->expire_at)) {
            return [
                'status' => false,
                'message' => 'This coupon has expired.'
            ];
        }
        $item_quantity = cart_item_quantity();
        if ($coupon->min_quantity !== null && $item_quantity < $coupon->min_quantity) {
            return [
                'status' => false,
                'message' => "Minimum {$coupon->min_quantity} products are required."
            ];
        }
        if ($coupon->max_quantity !== null && $item_quantity > $coupon->max_quantity) {
            return [
                'status' => false,
                'message' => "Maximum {$coupon->max_quantity} products are allowed."
            ];
        }
        if ($coupon->min_cart_value !== null && $subtotal < (float) $coupon->min_cart_value) {
            return [
                'status' => false,
                'message' => "Minimum {$coupon->min_cart_value} TK required in cart."
            ];
        }
        if ($coupon->max_cart_value !== null && $subtotal > (float) $coupon->max_cart_value) {
            return [
                'status' => false,
                'message' => "Maximum {$coupon->max_cart_value} TK allowed in cart."
            ];
        }
        $discountableAmount = round(max(0, $subtotal - $productDiscount), 2);

        if ($discountableAmount <= 0) {
            return [
                'status' => false,
                'message' =>  'No payable amount available for coupon.'
            ];
        }
        if ($coupon->total_usage_limit !== null) {
            $totalUsedCount = CouponUsage::query()
                ->where('coupon_id', $coupon->id)
                ->sum('used_count');

            if ($totalUsedCount >= (int) $coupon->total_usage_limit) {
                return [
                    'status' => false,
                    'message' => 'This coupon has reached its total usage limit.'
                ];
            }
        }
        $userId = Auth::id();
        if ($coupon->usage_limit_per_user !== null) {
            if (!$userId) {
                return [
                    'status' => false,
                    'message' => 'Please login to use this coupon.'
                ];
            }
            $userUsedCount = CouponUsage::query()
                ->where('coupon_id', $coupon->id)
                ->where('user_id', $userId)
                ->sum('used_count');

            if ($userUsedCount >= (int) $coupon->usage_limit_per_user) {
                return [
                    'status' => false,
                    'message' => "Coupon usage limit reached ({$coupon->usage_limit_per_user})."
                ];
            }
        }
        $discountValue = (float) $coupon->discount_value;
        if (!is_finite($discountValue) || $discountValue <= 0) {
            return [
                'status' => false,
                'messae' => 'Invalid coupon discount value.'
            ];
        }
        $couponDiscount = match ($coupon->discount_type) {
            'fixed' => min($discountValue, $discountableAmount),
            'percentage', 'percent' => ($discountValue >= 0 && $discountValue <= 100 ? ($discountableAmount * $discountValue) / 100 : null),
            default => null,
        };

        if ($couponDiscount === null) {
            return [
                'status' => false,
                'message' => 'Invalid coupon discount type or value.'
            ];
        }
        $couponDiscount = round(min($discountableAmount, $couponDiscount), 2);
        return [
            'status' => true,
            'message' => 'Coupon applied successfully.',
            'coupon' => $coupon,
            'product_discount' => $discountableAmount,
            'coupon_discount' => $couponDiscount,
        ];
    }
}
