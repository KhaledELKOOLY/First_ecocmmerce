<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return response()->json([
            'status' => true,
            'message' => 'Successfully.',
            'data' => $categories,
        ]);

    }

    public function show($id)
    {
        $categories = Category::find($id);
        return response()->json([
            'status' => true,
            'message' => 'Successfully.',
            'data' => $categories,
        ]);

    }



    public function Update(Request $request,$id)
    {
        $category = Category::find($id);

        $request->validate([
            'name' => ['required','string','max:255'],
            'slug'=> ['required','string'],
            'description' =>['nullable','string'],
            'is_active' => ['boolean'],
            'type' => ['enum'],
            'image' => ['required', 'image', 'max:20000']

        ]);

        return response()->json([
            'status' => true,
            'message'=> 'Update Successfully.',
            'data'=> $category
        ]);

        


    }




    public function delete($id)
    {
        $category = Category::find($id);
        $category->delete();

        return response()->json([
            'status' => true,
            'message' => 'deleted successfully.'
        ]);
    }



    public function addnew(Request $request)
    {
        $request->validate([
            'name'=> ['required','string','max:255'],
            'slug'=> ['required','string'],
            'description'=> ['nullable','string'],
            'is_active' => ['boolean'],
            'type' => ['nullable'],
            
        ]);

        $category = Category::create([
            'name'=> $request->name,
            'slug'=> $request->slug,
            'description' => $request->description,
            'type'=> $request->type,
            'is_active' => $request-> is_active,
        ]);

        return response()->json([
            'status'=> true,
            'message'=> 'Successfully.',
            'data'=> $category,
        ]);
    }
}
