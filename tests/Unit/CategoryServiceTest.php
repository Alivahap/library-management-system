<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_category_generates_unique_slug_on_collision(): void
    {
        Category::factory()->create(['name' => 'My Book', 'slug' => 'my-book']);

        $category = (new CategoryService)->createCategory(['name' => 'My-Book']);

        $this->assertSame('my-book-1', $category->slug);
    }

    public function test_cannot_delete_category_that_has_books(): void
    {
        $category = Category::factory()->create();
        $category->books()->create([
            'title' => 'Kitap',
            'slug' => 'kitap',
            'summary' => 'Özet',
            'description' => '<p>İçerik</p>',
        ]);

        $this->expectExceptionMessage('Bu kategoriye ait kitaplar bulunduğundan kategori silinemez.');

        (new CategoryService)->deleteCategory($category);
    }
}
