<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CategoryService;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;
use Exception;

class CategoryController extends Controller
{
   
    public function __construct(
        protected CategoryService $categoryService
    ) {}

    public function index(): View
    {
        Gate::authorize('manage-library');

        $categories = Category::withCount('books')->latest()->get();

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        Gate::authorize('manage-library');

        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        // İş mantığı servise devredildi
        $this->categoryService->createCategory($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori başarıyla eklendi.');
    }

    public function edit(Category $category): View
    {
        Gate::authorize('manage-library');
        return view('categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('manage-library');

        $this->categoryService->updateCategory($category, $request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori başarıyla güncellendi.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('manage-library');

        try {
            $this->categoryService->deleteCategory($category);
            return redirect()->route('admin.categories.index')->with('success', 'Kategori başarıyla silindi.');
        } catch (Exception $e) {
            $message = str_contains($e->getMessage(), 'kitap')
                ? $e->getMessage()
                : 'Kategori silinirken bir hata oluştu. Lütfen daha sonra tekrar deneyin.';

            return redirect()->route('admin.categories.index')->with('error', $message);
        }
    }
}