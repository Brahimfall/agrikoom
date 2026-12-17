<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_image_is_saved_even_if_column_was_missing(): void
    {
        Storage::fake('public');
        Schema::table('categories', fn ($t) => $t->dropColumn('image'));
        $this->assertFalse(Schema::hasColumn('categories', 'image'));

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $category = Category::create(['name' => 'Cereales', 'slug' => 'cereales', 'is_active' => true]);

        $this->actingAs($admin)->patch(route('admin.categories.update', $category), [
            'name' => 'Cereales', 'slug' => 'cereales', 'is_active' => 1,
            'image_file' => UploadedFile::fake()->image('c.jpg', 800, 600),
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertTrue(Schema::hasColumn('categories', 'image'));
        $path = $category->fresh()->getAttributes()['image'];
        $this->assertStringStartsWith('categories/', $path);
        Storage::disk('public')->assertExists($path);
        $this->assertStringContainsString('storage/'.$path, $category->fresh()->image_url);
    }

    public function test_credits_page_is_public(): void
    {
        $this->get('/credits-photos')->assertOk()->assertSee('Crédits photos')->assertSee('Pacocreat');
    }
}
