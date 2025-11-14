<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequestCategory;
use App\Http\Requests\updateRequestCategory;
use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cate=category::all();
        return response()->json([
        $cate   ], 200);    }

    
    public function store(StoreRequestCategory $request)
    {
        $data=$request->validated();
        $cate=category::create($data);
        return response()->json([
            'message' => 'category created successfully',
            'data' => $cate
        ], 201);
    }

   
    public function update(updateRequestCategory $request, category $category)
    {
        $data=$request->validated();
         $category->update([
        'category_name' => $data['category_name'],
    ]);

    return response()->json([
        'message' => 'Category updated successfully',
        'category' => $category
    ], 200);

    }

    
    public function destroy(category $category)
    {
            $category->delete();

        return response()->json(['message' => 'category deleted successfully'], 200);

    }
}
