<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = $request->string('category')->toString();
        $type = $request->string('type')->toString();

        if (! in_array($type, ['medicine', 'medical_supplies'], true)) {
            $type = '';
        }

        $products = Product::query()
            ->with('category')
            ->when($type !== '', function ($query) use ($type) {
                $query->whereHas('category', fn ($category) => $category->where('type', $type));
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', fn ($category) => $category->where('slug', $categorySlug));
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::query()
                ->when($type !== '', fn ($query) => $query->where('type', $type))
                ->orderBy('name')
                ->get(),
            'activeCategory' => $categorySlug,
            'activeType' => $type,
        ]);
    }

    public function show(Product $product): View
    {
        $product->load('category');

        return view('products.show', [
            'product' => $product,
        ]);
    }
}
