<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_index_is_public(): void
    {
        $book = Book::factory()->create();

        $response = $this->get(route('catalog.index'));

        $response->assertOk();
        $response->assertSee($book->title, false);
    }

    public function test_catalog_show_displays_book_by_slug(): void
    {
        $book = Book::factory()->create(['slug' => 'ornek-kitap']);

        $this->get(route('catalog.show', $book->slug))
            ->assertOk()
            ->assertSee($book->title, false);
    }

    public function test_soft_deleted_book_is_not_on_catalog(): void
    {
        $book = Book::factory()->create();
        $book->delete();

        $this->get(route('catalog.index'))->assertOk()->assertDontSee($book->title, false);
        $this->get(route('catalog.show', $book->slug))->assertNotFound();
    }

    public function test_legacy_books_url_redirects_to_catalog(): void
    {
        $book = Book::factory()->create(['slug' => 'eski-url']);

        $this->get("/books/{$book->slug}")
            ->assertRedirect(route('catalog.show', $book, 301));
    }
}
