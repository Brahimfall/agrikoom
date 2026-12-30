<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogVisibilityTest extends TestCase
{
    use RefreshDatabase;

    private function article(string $title, string $slug): Article
    {
        return Article::create([
            'title' => $title, 'slug' => $slug, 'category' => 'Conseils & Pratiques', 'excerpt' => 'Résumé', 'content' => 'Texte',
            'status' => 'published', 'published_at' => now()->subMinute(), 'reading_time' => 5,
        ]);
    }

    public function test_guides_come_right_after_the_listings_on_the_home_page(): void
    {
        $this->article('Culture du piment au Sénégal', 'piment');

        $this->get('/')->assertOk()->assertSeeInOrder(['id="categories"', 'id="home-blog"', 'Culture du piment', 'id="home-how"'], false);
    }

    public function test_a_listing_links_only_to_guides_about_its_product(): void
    {
        $this->article('Culture du piment au Sénégal', 'piment');
        $this->article('Greffage des arbres fruitiers', 'greffage');
        $this->article("Culture de l'oignon au Sénégal", 'oignon');
        $category = Category::firstOrCreate(['slug' => 'legumes'], ['name' => 'Legumes', 'is_active' => true]);
        $listing = fn (string $title) => Listing::create([
            'user_id' => User::factory()->create()->id, 'category_id' => $category->id, 'type' => 'offer', 'title' => $title, 'product' => $title,
            'description' => 'Description', 'price' => 500, 'location' => 'Thiès', 'status' => 'active',
        ]);

        $this->get(route('listings.show', $listing('Piments verts frais')))->assertOk()
            ->assertSee('Nos conseils sur ce produit')->assertSee('/blog/piment')->assertDontSee('/blog/greffage');
        $this->get(route('listings.show', $listing('Oignon violet')))->assertOk()->assertSee('/blog/oignon')->assertDontSee('/blog/piment');
        $this->get(route('listings.show', $listing('Tracteur Massey')))->assertOk()->assertDontSee('Nos conseils sur ce produit');
    }
}
