<?php
namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\View\View;


class HomeController extends Controller{
    public function __invoke(): View
    {
        $books = Book::with('genre')
            ->orderBy('title')
            ->take(3)
            ->get();

        return view('home', compact('books'));
    }

}


