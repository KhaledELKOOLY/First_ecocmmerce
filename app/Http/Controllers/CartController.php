<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
  public function add(Request $request)
  {
        $request->validate([
           'user_id' => ['required', 'integer', 'exists:users,id'],
           'product_id' => ['required', 'integer', 'exists:products,id']

        ]);

        $cart = Cart::create([
            'user_id'=> $request->user_id,
            'product_id' => $request->product_id
        ]);

        return response()->json([
            'status' => true,
            'message'=> 'Successfully.',
            'data' => $cart
        ]);


  }

    public function index()
    {
        $carts = Cart::all();

        return response()->json([
            'statuc' => true,
            'message' => 'Successfylly.',
            'data' => $carts
        ]);
    }
}
