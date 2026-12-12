
<?php

if (!function_exists('cart_summary')) {
    function cart_summary(float $subtotal = 0, float $productDiscount = 0, float $couponDiscount = 0): array
    {
        $subtotal = round($subtotal, 2);
        $productDiscount = round($productDiscount, 2);
        $afterProductDiscount = round($subtotal - $productDiscount, 2);
        $couponDiscount = round($couponDiscount, 2);
        $grandTotal = round($afterProductDiscount - $couponDiscount, 2);

        return [
            'subtotal' => $subtotal,
            'product_discount' => $productDiscount,
            'coupon_discount' => $couponDiscount,
            'grand_total' => $grandTotal,
        ];
    }
}
