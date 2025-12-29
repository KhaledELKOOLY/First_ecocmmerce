<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::Query();

        if($request->filled('search'))
        {
            $products->where(function($q) use ($request)
            {
                 $q->where('name','like','%'.$request->search.'%');
            });
        }

        if($request->filled('category_id'))
        {
            $products->where('category_id', $request->category_id);
        }

        if($request->filled('price'))
        {
            $products->where('price', $request->price);
        }


        return response()->json([
            'status' => true,
            'message' => 'Successfully.',
            'data'=> $products
        ]);
    }

    public function show($id)
    {
        $product = Product::find($id);
        return response()->json([
            'status'=> true,
            'message'=> 'Successfully.',
            'data'=> $product,
        ]);
    }





    public function addnew(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required'],
            'description' => ['required', 'string'],
             'category_id' => ['required', 'integer', 'exists:categories,id'],
            'storage' => ['required', 'string']
        ]);

        $product = Product::create([
            'name'=> $request->name,
            'price'=> $request->price,
            'description'=> $request->description,
            'category_id' => $request->category_id,
            'storage' => $request->storage
        ]);


        return response()->json([
            'status'=> true,
            'message'=> 'Successfully.',
            'data'=> $product
        ]);
    }


    public function update(Request $request, $id)
    {
        $product = Product::find($id);


        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'float'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'category_id'],
            'storage' => ['required', 'string']
        ]);

        return response()->json([
            'status'=> true,
            'message'=> 'Successfully.',
            'data'=> $product
        ]);
    }

    public function deleted($id)
    {
        $product = Product::find($id);
        $product->delete();
        return response()->json([
            'statuc' => true,
            'message'=> 'Deleted successfully.',
        ]);
    }
}
