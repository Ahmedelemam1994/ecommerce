<?php

// app/Http/Controllers/CartController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Http\Requests\CheckoutRequest;
class CartController extends Controller
{
    // عرض السلة
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        return view('frontend.cart.index', compact('cart'));
    }

    // إضافة منتج للسلة (AJAX)
    public function addAjax(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = (int) $request->input('product-quanity', 1);

        $cart = $request->session()->get('cart', []);
        if(isset($cart[$id])){
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'name' => $product->title,
                'price' => $product->price,
                'quantity' => $quantity,
            ];
        }
        $request->session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart_count' => array_sum(array_column($cart, 'quantity')),
            'message' => 'تم إضافة المنتج للسلة'
        ]);
    }

    // تحديث الكمية (AJAX)
    public function updateQuantity(Request $request, $id)
    {
        $quantity = (int) $request->input('quantity', 1);
        $cart = $request->session()->get('cart', []);

        if(isset($cart[$id])){
            $cart[$id]['quantity'] = $quantity;
            $request->session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'cart_count' => array_sum(array_column($cart, 'quantity')),
            'total' => array_sum(array_map(fn($item)=>$item['price']*$item['quantity'], $cart))
        ]);
    }

    // حذف منتج من السلة (AJAX)
    public function removeAjax(Request $request, $id)
    {
        $cart = $request->session()->get('cart', []);
        if(isset($cart[$id])){
            unset($cart[$id]);
            $request->session()->put('cart', $cart);
        }

        return response()->json([
            'success' => true,
            'cart_count' => array_sum(array_column($cart, 'quantity')),
        ]);
    }


    public function checkout(CheckoutRequest $request)
    {
        $cart = $request->session()->get('cart', []);

        if(empty($cart)){
            return response()->json([
                'success' => false,
                'message' => 'السلة فارغة'
            ]);
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => array_sum(array_map(fn($item)=>$item['price']*$item['quantity'], $cart)),
            'status' => 'pending',
        ]);

        foreach($cart as $id => $item){
            $order->products()->attach($id, [
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        $request->session()->forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'تم تنفيذ الطلب بنجاح',
            // 'redirect' => route('orders'), // رابط تسجيل الدخول
            'cart_count' => 0
        ]);
    }
}
