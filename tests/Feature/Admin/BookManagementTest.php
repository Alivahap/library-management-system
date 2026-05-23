<?php

namespace Tests\Feature\Admin;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_admin_can_create_book(): void
    {
        $admin = $this->adminUser();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.books.store'), [
            'category_id' => $category->id,
            'title' => 'Yeni Kitap',
            'summary' => 'Kısa özet metni.',
            'description' => '<p>Detaylı açıklama.</p>',
        ]);

        $response->assertRedirect(route('admin.books.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('books', [
            'title' => 'Yeni Kitap',
            'slug' => 'yeni-kitap',
            'category_id' => $category->id,
        ]);
    }

    public function test_admin_can_create_book_with_cover_image(): void
    {
        $admin = $this->adminUser();
        $category = Category::factory()->create();
        $image = UploadedFile::fake()->image('kapak.jpg', 200, 200);

        $this->actingAs($admin)->post(route('admin.books.store'), [
            'category_id' => $category->id,
            'title' => 'Görselli Kitap',
            'summary' => 'Özet.',
            'description' => '<p>Açıklama.</p>',
            'image' => $image,
        ])->assertRedirect(route('admin.books.index'));

        $book = Book::where('title', 'Görselli Kitap')->first();
        $this->assertNotNull($book->image_path);
        Storage::disk('public')->assertExists($book->image_path);
    }

    public function test_admin_can_update_book(): void
    {
        $admin = $this->adminUser();
        $book = Book::factory()->create(['title' => 'Eski Başlık', 'slug' => 'eski-baslik']);

        $this->actingAs($admin)->put(route('admin.books.update', $book), [
            'category_id' => $book->category_id,
            'title' => 'Güncel Başlık',
            'summary' => $book->summary,
            'description' => $book->description,
        ])->assertRedirect(route('admin.books.index'));

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Güncel Başlık',
            'slug' => 'guncel-baslik',
        ]);
    }

    public function test_admin_can_soft_delete_book(): void
    {
        $admin = $this->adminUser();
        $book = Book::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.books.destroy', $book))
            ->assertRedirect(route('admin.books.index'));

        $this->assertSoftDeleted('books', ['id' => $book->id]);
    }

    public function test_admin_can_restore_book_from_trash(): void
    {
        $admin = $this->adminUser();
        $book = Book::factory()->create();
        $book->delete();

        $this->actingAs($admin)
            ->post(route('admin.books.restore', $book->id))
            ->assertRedirect(route('admin.books.trash'));

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'deleted_at' => null,
        ]);
    }

    public function test_admin_can_force_delete_book_from_trash(): void
    {
        $admin = $this->adminUser();
        $book = Book::factory()->create(['image_path' => 'books/test.jpg']);
        Storage::disk('public')->put('books/test.jpg', 'fake');
        $book->delete();

        $this->actingAs($admin)
            ->delete(route('admin.books.force-destroy', $book->id))
            ->assertRedirect(route('admin.books.trash'));

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_trash_page_lists_soft_deleted_books(): void
    {
        $admin = $this->adminUser();
        $book = Book::factory()->create(['title' => 'Silinecek Kitap']);
        $book->delete();

        $this->actingAs($admin)
            ->get(route('admin.books.trash'))
            ->assertOk()
            ->assertSee('Silinecek Kitap', false);
    }

    public function test_book_requires_valid_category(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post(route('admin.books.store'), [
                'category_id' => 99999,
                'title' => 'Geçersiz',
                'summary' => 'Özet',
                'description' => '<p>İçerik</p>',
            ])
            ->assertSessionHasErrors('category_id');
    }
}
