<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $books = Book::with('genre')
            ->orderBy('title')
            ->paginate(8);

        return view('books.index', compact('books'));
    }
    public function show(Book $book): View
    {
        $book->load('genre');

        return view('books.show', compact('book'));
    }
}