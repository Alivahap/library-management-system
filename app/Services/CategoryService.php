<?php

namespace App\Services;

use App\Models\Category;
use Exception;
use Illuminate\Support\Str;

class CategoryService
{
    public function createCategory(array $data): Category
    {
        $data['slug'] = $this->uniqueSlug($data['name']);

        return Category::create($data);
    }

    public function updateCategory(Category $category, array $data): bool
    {
        if (isset($data['name'])) {
            $data['slug'] = $this->uniqueSlug($data['name'], $category->id);
        }

        return $category->update($data);
    }

    public function deleteCategory(Category $category): bool
    {
        if ($category->books()->exists()) {
            throw new Exception('Bu kategoriye ait kitaplar bulunduğundan kategori silinemez.');
        }

        return $category->delete();
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (Category::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
