<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\JobOffer;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobsMarketplaceTabTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_pages_offer_a_marketplace_tab_and_preview(): void
    {
        $category = Category::firstOrCreate(['slug' => 'legumes'], ['name' => 'Legumes', 'is_active' => true]);
        Listing::create([
            'user_id' => User::factory()->create()->id, 'category_id' => $category->id, 'type' => 'offer',
            'title' => 'Oignon violet de Galmi', 'product' => 'Oignon', 'unit' => 'kg', 'location' => 'Louga',
            'status' => 'active', 'available_from' => now(), 'expires_at' => now()->addDays(30),
        ]);
        $job = JobOffer::create([
            'title' => 'Technicien agricole', 'slug' => 'technicien-agricole', 'company' => 'AGROPONIC SARL',
            'location' => 'Dakar', 'summary' => 'Offre agricole de test.', 'status' => 'active',
        ]);

        foreach ([route('jobs.index'), route('jobs.show', $job)] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('Marketplace agricole')
                ->assertSee('Oignon violet de Galmi')
                ->assertSee('Publiée');
        }
    }

    public function test_listing_cards_show_publication_date_and_site_name(): void
    {
        $category = Category::firstOrCreate(['slug' => 'legumes'], ['name' => 'Legumes', 'is_active' => true]);
        Listing::create([
            'user_id' => User::factory()->create()->id, 'category_id' => $category->id, 'type' => 'offer',
            'title' => 'Tomates de Rufisque', 'product' => 'Tomate', 'unit' => 'kg', 'location' => 'Rufisque',
            'status' => 'active', 'available_from' => now(), 'expires_at' => now()->addDays(30),
        ]);

        $this->get(route('home'))->assertOk()
            ->assertSee('Tomates de Rufisque')
            ->assertSee('Publiée')
            ->assertSee('Agrikoom')
            ->assertDontSee('AgriKoom');
    }
}
