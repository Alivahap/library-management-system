<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        if (Gate::allows('manage-library')) {
            return view('dashboard', [
                'isAdmin' => true,
                'stats' => [
                    'totalBooks' => Book::count(),
                    'totalCategories' => Category::count(),
                    'booksWithoutCover' => Book::whereNull('image_path')->count(),
                    'booksThisMonth' => Book::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count(),
                    'trashedBooks' => Book::onlyTrashed()->count(),
                ],
            ]);
        }

        return view('dashboard', [
            'isAdmin' => false,
            'stats' => null,
        ]);
    }
}
