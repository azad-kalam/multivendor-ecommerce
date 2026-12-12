<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Http\Requests\FrontEnd\CartRequest;
use App\Services\FrontEnd\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        return view('frontend.carts.index');
    }

    public function store(CartRequest $request)
    {
        $validatedData = $request->validated();
        $resultData = $this->cartService->create_cart($validatedData);

        if (!$resultData['status']) {
            return response()->json($resultData, 422);
        }
        return $this->render_cart_and_summary(
            $resultData['message'] ?? 'Product added to cart successfully.'
        );
    }

    public function update(CartRequest $request, int $cartId)
    {
        $validatedData = $request->validated();
        $result = $this->cartService->update_cart(
            $cartId,
            $validatedData['product_quantity']
        );

        if (!$result['status']) {
            return response()->json($result, 422);
        }
        return $this->render_cart_and_summary($result['message']);
    }

    public function destroy(int $cartId)
    {
        $result = $this->cartService->delete_cart($cartId);

        if (!$result['status']) {
            return response()->json($result, 422);
        }
        return $this->render_cart_and_summary($result['message']);
    }


    public function apply_coupon(Request $request)
    {
        $validated = $request->validate([
            'coupon_code' => ['required', 'string', 'max:30'],
        ]);
        $cartData = $this->cartService->index_cart();

        if (empty($cartData['items'])) {
            return response()->json([
                'status' => false,
                'message' => 'Your cart is empty.',
            ], 422);
        }
        $result = $this->cartService->apply_coupon($validated['coupon_code'], $cartData['subtotal'], $cartData['product_discount']);
        if (!$result['status']) {
            return response()->json($result, 422);
        }
        Session::put('coupon_code', $result['coupon']->coupon_code);
        return $this->render_cart_and_summary('Coupon applied successfully.');
    }

    public function remove_coupon()
    {
        Session::forget('coupon_code');
        return $this->render_cart_and_summary('Coupon removed successfully.');
    }

    public function render_cart_and_summary(string $message = 'Cart refreshed', ?array $cartData = null)
    {
        $cartData = $this->cartService->index_cart();

        $cartTable = view('frontend.carts.AJAX.ajax_cart_item', [
            'cart_items' => $cartData['items'],
        ])->render();

        $cartSummary = view('frontend.carts.AJAX.ajax_cart_summary', [
            'subtotal' => $cartData['subtotal'],
            'product_discount' => $cartData['product_discount'],
            'coupon_code' => $cartData['coupon_code'] ?? null,
            'coupon_message' => $cartData['coupon_message'] ?? null,
            'coupon_discount' => $cartData['coupon_discount'],
            'grand_total' => $cartData['grand_total'],
        ])->render();

        return response()->json([
            'status' => true,
            'message' => $message,
            'cart_item_quantity' => cart_item_quantity(),
            'cart_table' => $cartTable,
            'cart_summary' => $cartSummary,
        ]);
    }
}
