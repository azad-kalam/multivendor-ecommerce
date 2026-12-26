<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        $latestProducts = Product::with([
            'images',
            'variants',
            'subcategory.category'
        ])->latest()->take(8)->get();

        $category_products = Category::with([
            'subcategories.products.images',
            'subcategories.products.variants'
        ])->get();

        $subcategory_products = Subcategory::with([
            'products.images',
            'products.variants',
            'category'
        ])->get();

        return view('homepage.index', compact(
            'categories',
            'latestProducts',
            'category_products',
            'subcategory_products'
        ));
    }


    public function index()
    {
        $categoryFields    = ['id', 'name'];
        $subcategoryFields = ['id', 'category_id', 'subcategory_name'];
        $productFields     = ['id', 'subcategory_id', 'name', 'short_description', 'slug', 'status'];
        $imageFields       = ['id', 'product_id', 'public_path', 'created_at'];
        $variantFields     = ['id', 'product_id', 'regular_price', 'selling_price', 'discount_type', 'discount_value'];

        $latestProducts = Product::select($productFields)
            ->with([
                'subcategory:' . implode(',', $subcategoryFields),
                'subcategory.category:' . implode(',', $categoryFields),
                'images:' . implode(',', $imageFields),
                'variants:' . implode(',', $variantFields),
            ])
            ->where('status', 1)
            ->orderByDesc('id')
            ->paginate(8);

        $categoryProducts = Product::query()
            ->select($productFields)
            ->where('status', 1)
            ->whereHas('subcategory', function ($q) {
                $q->where('subcategory_status', 'active')
                    ->whereHas('category', function ($cq) {
                        $cq->where('status', 'active');
                    });
            })
            ->with([
                'subcategory' => fn($q) => $q->select($subcategoryFields)->orderByDesc('id'),
                'subcategory.category' => fn($q) => $q->select($categoryFields)->orderByDesc('id'),
                'images' => fn($q) => $q->select($imageFields)->orderByDesc('id'),
                'variants' => fn($q) => $q->select($variantFields)->orderByDesc('id'),
            ])
            ->orderByDesc('id')
            ->paginate(8);

        // 3. Subcategory-wise Products (Active Category > Active Subcategory > Active Product)
        $subcategoryProducts = Product::query()
            ->select($productFields)
            ->where('status', 1)
            ->whereHas('subcategory', function ($q) {
                $q->where('subcategory_status', 'active')
                    ->whereHas('category', function ($cq) {
                        $cq->where('status', 'active');
                    });
            })
            ->with([
                'subcategory' => fn($q) => $q->select($subcategoryFields)->orderByDesc('id'),
                'subcategory.category' => fn($q) => $q->select($categoryFields)->orderByDesc('id'),
                'images' => fn($q) => $q->select($imageFields)->orderByDesc('id'),
                'variants' => fn($q) => $q->select($variantFields)->orderByDesc('id'),
            ])
            ->orderByDesc('id')
            ->paginate(8);



        return view('homepage.index', compact('latestProducts', 'categoryProducts', 'subcategoryProducts'));
    }
}
