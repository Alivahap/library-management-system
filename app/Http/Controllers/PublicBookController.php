<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\View\View;

class PublicBookController extends Controller
{
    public function index(): View
    {
        $books = Book::with('category')->latest()->paginate(15);

        return view('catalog.index', compact('books'));
    }

    public function show(Book $book): View
    {
        $book->load('category');

        return view('catalog.show', compact('book'));
    }
}
