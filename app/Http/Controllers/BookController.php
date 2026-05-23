<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Services\BookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;
use Exception;

class BookController extends Controller
{
   
    public function __construct(
        protected BookService $bookService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage-library');

        $books = Book::with('category')->latest()->paginate(15);
        $trashCount = Book::onlyTrashed()->count();

        return view('books.index', compact('books', 'trashCount'));
    }

    public function trash(): View
    {
        Gate::authorize('manage-library');

        $books = Book::onlyTrashed()->with('category')->latest('deleted_at')->paginate(15);
        $trashCount = $books->total();

        return view('books.trash', compact('books', 'trashCount'));
    }

    public function restore(int $id): RedirectResponse
    {
        Gate::authorize('manage-library');

        $book = Book::onlyTrashed()->findOrFail($id);
        $this->bookService->restoreBook($book);

        return to_route('admin.books.trash')->with('success', 'Kitap geri yüklendi.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        Gate::authorize('manage-library');

        try {
            $book = Book::onlyTrashed()->findOrFail($id);
            $this->bookService->forceDeleteBook($book);

            return to_route('admin.books.trash')->with('success', 'Kitap kalıcı olarak silindi.');
        } catch (Exception $e) {
            return to_route('admin.books.trash')->with('error', 'Kitap kalıcı silinirken bir hata oluştu.');
        }
    }

    public function show(Book $book): View
    {
        Gate::authorize('manage-library');

        $book->load('category');

        return view('books.show', compact('book'));
    }

    public function create(): View
    {
        // Yetki Kontrolü
        Gate::authorize('manage-library');

        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        // Yetki Kontrolü
        Gate::authorize('manage-library');

        try {
            $this->bookService->createBook($request->validated());
            return redirect()->route('admin.books.index')->with('success', 'Kitap başarıyla yüklendi.');
        } catch (Exception $e) {
           
           return redirect()->back()->withInput()->with('error', 'İşlem sırasında sunucu taraflı bir hata oluştu. Lütfen daha sonra tekrar deneyin.');
        }
    }

    public function edit(Book $book): View
    {
        // Yetki Kontrolü
        Gate::authorize('manage-library');

        $book->load('category');
        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        // Yetki Kontrolü
        Gate::authorize('manage-library');

        try {
            $this->bookService->updateBook($book, $request->validated());
            return to_route('admin.books.index')->with('success', 'Kitap başarıyla güncellendi.');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'İşlem sırasında sunucu taraflı bir hata oluştu. Lütfen daha sonra tekrar deneyin.');
        }
    }

    public function destroy(Book $book): RedirectResponse
    {
        Gate::authorize('manage-library');

        try {
            $this->bookService->deleteBook($book);
            return redirect()->route('admin.books.index')->with('success', 'Kitap çöp kutusuna taşındı.');
        } catch (Exception $e) {
            return redirect()->route('admin.books.index')->with('error', 'Kitap silinirken bir hata oluştu. Lütfen daha sonra tekrar deneyin.');
        }
    }
}