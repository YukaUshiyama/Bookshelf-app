<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('genres')
            ->withAvg('reviews', 'rating')
            ->paginate(12);

        return view('books.index', compact('books'));
    }
    public function create()
    {
    return view('books.create');
    }
}