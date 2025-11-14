<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class bookUserController extends Controller
{
    public function buy(Request $request, $bookId)
    {
        $user = Auth::user();  
        $book = Book::findOrFail($bookId);

        $user->books()->attach($bookId); 

        return response()->json([
            'message' => 'Book purchased successfully',
            'book' => $book
        ], 200);
    }

    public function booksWithUserCount()
    {
        $books = Book::withCount('users')->get();

        return response()->json($books);
    }

    public function usersWithBooks()
    {
        $users = User::with('books')->get();

        return response()->json($users);
    }

    public function topBook()
    {
        $topBook = Book::withCount('users')
            ->orderBy('users_count', 'desc')
            ->first();

        return response()->json($topBook);
    }

    public function userPurchaseCount()
    {
        $users = User::withCount('books')->get();

        return response()->json($users);
    }
}
