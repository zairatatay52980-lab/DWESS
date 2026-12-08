<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\View\View;

class GenreController extends Controller
{
    public function show(Genre $genre): View
    {
        $books = $genre->books()
            ->orderBy('title')
            ->get();

        return view('genres.show', compact('genre', 'books'));
    }
}