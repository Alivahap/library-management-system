<?php

namespace Tests\Feature\Admin;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_category(): void
    {
        $admin = $this->adminUser();

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Bilim Kurgu',
        ]);

        $response->assertRedirect(route('admin.categories.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'name' => 'Bilim Kurgu',
            'slug' => 'bilim-kurgu',
        ]);
    }

    public function test_admin_can_update_category(): void
    {
        $admin = $this->adminUser();
        $category = Category::factory()->create(['name' => 'Eski Ad', 'slug' => 'eski-ad']);

        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Yeni Ad',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Yeni Ad',
            'slug' => 'yeni-ad',
        ]);
    }

    public function test_admin_can_delete_empty_category(): void
    {
        $admin = $this->adminUser();
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSoftDeleted('categories', ['id' => $category->id]);
    }

    public function test_admin_cannot_delete_category_with_books(): void
    {
        $admin = $this->adminUser();
        $category = Category::factory()->create();
        Book::factory()->create(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'deleted_at' => null,
        ]);
    }

    public function test_category_name_must_be_unique(): void
    {
        $admin = $this->adminUser();
        Category::factory()->create(['name' => 'Roman']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), ['name' => 'Roman'])
            ->assertSessionHasErrors('name');
    }
}
