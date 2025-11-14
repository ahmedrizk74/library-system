<?php

namespace App\Http\Controllers;

use App\Http\Requests\storeRequestbooks;
use App\Http\Requests\UpdateRequestBook;
use App\Http\Requests\updateRequestCategory;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books=Book::all();
         return response()->json([
        $books  ], 200);   
     }
    

   
     
    public function store(storeRequestbooks $request)
    {
        $data=$request->validated();
        if($request->hasFile('Cover')){
        $path = $request->file('Cover')->store('book', 'public');
         $data['Cover'] = $path;   
        }
       $book=Book::create($data);
          return response()->json([
            'message' => 'book created successfully',
            'data' => $book
        ], 201);
    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    $book = Book::findOrFail($id);
        return response()->json([
        'message' => 'Book retrieved successfully',
        'data' => $book
    ], 200);
    }

    public function update(UpdateRequestBook $request, string $id)
    {
        $book = Book::findOrFail($id); 
        $data=$request->validated();
      if($request->hasFile('Cover')){
   if ($book->Cover && Storage::disk('public')->exists($book->Cover)) {
            Storage::disk('public')->delete($book->Cover);
   }
        $path = $request->file('Cover')->store('book', 'public');
        $data['Cover'] = $path;
      }
    //   dd($data);

          $book->update($data);
          return response()->json([
            'message' => 'book update successfully',
            'data' => $book
        ], 201);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id); 
        $book->delete();
         return response()->json(['message' => 'book deleted successfully'], 200);

    }


}

