<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppPhotosTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_gives_the_current_photo_after_a_change(): void
    {
        $category = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'is_active' => true, 'image' => 'categories/f.jpg']);
        $listing = Listing::create([
            'user_id' => User::factory()->create(['phone' => '771234567'])->id, 'category_id' => $category->id, 'type' => 'offer',
            'title' => 'Mangues', 'product' => 'Mangue', 'price' => 500, 'location' => 'Thiès', 'status' => 'active',
        ]);
        $this->getJson('/api/listings')->assertOk()->assertJsonPath('data.0.photo', null);

        $old = $listing->photos()->create(['path' => 'listings/a.jpg', 'sort_order' => 0]);
        $this->assertStringEndsWith('/storage/listings/a.jpg', $this->getJson('/api/listings')->json('data.0.photo'));

        $old->delete();
        $listing->photos()->create(['path' => 'listings/b.jpg', 'sort_order' => 1]);
        $response = $this->getJson('/api/listings')->assertDontSee('771234567');
        $this->assertStringEndsWith('/storage/listings/b.jpg', $response->json('data.0.photo'));
        $this->assertStringEndsWith('/storage/categories/f.jpg', $response->json('data.0.category.photo'));
        $this->assertSame(['id', 'name', 'location'], array_keys($response->json('data.0.user')));
        $this->assertSame(1, $response->json('last_page'));
    }

    public function test_listings_created_at_the_same_time_keep_a_stable_order(): void
    {
        $category = Category::create(['name' => 'Fruits', 'slug' => 'fruits', 'is_active' => true]);
        $user = User::factory()->create();
        $this->freezeTime();
        foreach (range(1, 25) as $i) {
            Listing::create(['user_id' => $user->id, 'category_id' => $category->id, 'type' => 'offer', 'title' => 'A'.$i,
                'product' => 'A', 'price' => 1, 'location' => 'Dakar', 'status' => 'active']);
        }
        $ids = array_merge(...array_map(fn ($p) => array_column($this->getJson('/api/listings?page='.$p)->json('data'), 'id'), [1, 2]));
        $this->assertSame(range(25, 1), $ids);
    }
}
