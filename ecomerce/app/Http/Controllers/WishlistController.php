<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = session()->get('wishlist', []);
        return view('wishlist', compact('wishlist'));
    }

    public function add(Request $request, Product $product)
    {
        $wishlist = session()->get('wishlist', []);
        $wishlist[$product->id] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'image_url' => $product->image_url,
        ];
        session(['wishlist' => $wishlist]);
        return response()->json(['success' => true, 'wishlist' => $wishlist]);
    }

    public function remove(Request $request, Product $product)
    {
        $wishlist = session()->get('wishlist', []);
        unset($wishlist[$product->id]);
        session(['wishlist' => $wishlist]);
        return response()->json(['success' => true, 'wishlist' => $wishlist]);
    }

    public function clear()
    {
        session()->forget('wishlist');
        return response()->json(['success' => true]);
    }
}
