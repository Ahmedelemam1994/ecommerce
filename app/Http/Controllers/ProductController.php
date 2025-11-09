<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->where('status', 1);

        // فلترة بالماركة إذا موجودة في الرابط
        if ($request->brand) {
            $brand = Brand::where('id', $request->brand)->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }

        // فلترة بالصنف إذا موجودة
        if ($request->category) {
            $category = Category::where('id', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // فلترة بالبحث إذا موجود
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);

        $brands = Brand::all();
        $categories = Category::all();

        return view('frontend.products.index', compact('products', 'brands', 'categories'));
    }

    // دالة الفلترة عبر AJAX
    public function filter(Request $request)
    {
        $query = Product::query()->where('status', 1);

        if($request->brand_id){
            $query->where('brand_id', $request->brand_id);
        }

        if($request->category_id){
            $query->where('category_id', $request->category_id);
        }

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);

        // لو AJAX رجع view جزئي
        if($request->ajax()){
            return view('frontend.products.partials.products', compact('products'))->render();
        }

        return view('frontend.products.index', compact('products'));
    }

    public function details(Product $product)
    {
        $products = Product::where('category_id', $product->category_id)->where('status', 1)->latest()->take(7)->get();
        return view('frontend.products.details', compact('product', 'products'));
    }

}
