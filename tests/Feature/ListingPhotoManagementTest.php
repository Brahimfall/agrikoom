<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ListingPhotoManagementTest extends TestCase
{
    use RefreshDatabase;

    private function listingWithPhotos(User $owner, array $paths): Listing
    {
        $category = Category::firstOrCreate(['slug' => 'legumes'], ['name' => 'Legumes', 'is_active' => true]);
        $listing = Listing::create([
            'user_id' => $owner->id, 'category_id' => $category->id, 'type' => 'offer', 'title' => 'Oignon',
            'product' => 'Oignon', 'unit' => 'kg', 'location' => 'Dakar', 'status' => 'active',
            'available_from' => now(), 'expires_at' => now()->addDays(30),
        ]);
        foreach ($paths as $i => $path) {
            Storage::disk('public')->put($path, 'x');
            $listing->photos()->create(['path' => $path, 'sort_order' => $i]);
        }

        return $listing;
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_owner_sees_and_deletes_a_photo_and_its_file(): void
    {
        $owner = User::factory()->create();
        $listing = $this->listingWithPhotos($owner, ['listings/a.jpg', 'listings/b.jpg']);

        $this->actingAs($owner)->get(route('listings.edit', $listing))
            ->assertOk()->assertSee('Photos actuelles (2/5)')->assertSee('Définir comme principale');

        $this->actingAs($owner)->delete(route('listings.photos.destroy', [$listing, $listing->photos->first()]))
            ->assertRedirect(route('listings.edit', $listing));

        $this->assertSame(['listings/b.jpg'], $listing->photos()->pluck('path')->all());
        Storage::disk('public')->assertMissing('listings/a.jpg');
        Storage::disk('public')->assertExists('listings/b.jpg');
    }

    public function test_admin_can_remove_demo_photo_without_deleting_shared_file(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $listing = $this->listingWithPhotos(User::factory()->create(), ['listings/demo/oignons.png']);

        $this->actingAs($admin)->delete(route('listings.photos.destroy', [$listing, $listing->photos->first()]))->assertRedirect();

        $this->assertSame(0, $listing->photos()->count());
        Storage::disk('public')->assertExists('listings/demo/oignons.png');
    }

    public function test_deleting_a_listing_keeps_shared_demo_file(): void
    {
        $owner = User::factory()->create();
        $listing = $this->listingWithPhotos($owner, ['listings/demo/riz.png', 'listings/c.jpg']);

        $this->actingAs($owner)->delete(route('listings.destroy', $listing))->assertRedirect();

        Storage::disk('public')->assertExists('listings/demo/riz.png');
        Storage::disk('public')->assertMissing('listings/c.jpg');
    }

    public function test_main_photo_moves_first(): void
    {
        $owner = User::factory()->create();
        $listing = $this->listingWithPhotos($owner, ['listings/a.jpg', 'listings/b.jpg', 'listings/c.jpg']);

        $this->actingAs($owner)->patch(route('listings.photos.main', [$listing, $listing->photos->last()]))->assertRedirect();

        $this->assertSame(['listings/c.jpg', 'listings/a.jpg', 'listings/b.jpg'], $listing->photos()->pluck('path')->all());
    }

    public function test_other_users_and_mismatched_photos_are_refused(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $listing = $this->listingWithPhotos($owner, ['listings/a.jpg']);
        $other = $this->listingWithPhotos($stranger, ['listings/z.jpg']);
        $photo = $listing->photos->first();

        $this->delete(route('listings.photos.destroy', [$listing, $photo]))->assertRedirect(route('login'));
        $this->actingAs($stranger)->delete(route('listings.photos.destroy', [$listing, $photo]))->assertForbidden();
        $this->actingAs($stranger)->patch(route('listings.photos.main', [$listing, $photo]))->assertForbidden();
        // Passer par sa propre annonce pour viser la photo d'un autre vendeur
        $this->actingAs($stranger)->delete(route('listings.photos.destroy', [$other, $photo]))->assertNotFound();

        $this->assertSame(1, $listing->photos()->count());
    }
}
