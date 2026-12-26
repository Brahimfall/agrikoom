<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\BestDeals;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BestDealsTest extends TestCase
{
    use RefreshDatabase;

    private function offer(string $slug, string $product, float $price, string $unit, array $more = []): Listing
    {
        $category = Category::firstOrCreate(['slug' => $slug], ['name' => $slug, 'is_active' => true]);

        return Listing::create($more + ['user_id' => User::factory()->create()->id, 'category_id' => $category->id, 'type' => 'offer',
            'title' => $product, 'product' => $product, 'price' => $price, 'unit' => $unit, 'location' => 'Dakar', 'status' => 'active']);
    }

    public function test_cheapest_offer_is_compared_per_kilo_with_the_others(): void
    {
        $best = $this->offer('cereales', 'Riz blanc', 280, 'kg');
        $this->offer('cereales', 'Riz brisé', 10000, 'sac', ['description' => 'Conditionnement : sac de 25 kg.']);
        $this->offer('cereales', 'Riz local', 17500, 'sac', ['description' => 'Sacs de 50 kg']);
        $this->offer('cereales', 'Riz sans poids', 1000, 'sac');
        $this->offer('cereales', 'Riz thaï', 100, 'kg');

        $deals = BestDeals::get();
        $this->assertSame([$best->id], $deals->keys()->all());
        $this->assertSame(375, $deals->first()->average);
        $this->assertSame(25, $deals->first()->percent);
        $this->assertSame(25, collect($this->getJson('/api/listings')->json('data'))->firstWhere('id', $best->id)['deal']);
        $this->get('/')->assertOk()->assertSee('Les moins chers du marché')->assertSee('−25 %', false);
    }

    public function test_no_deal_without_a_fair_comparison(): void
    {
        $this->offer('fruits', 'Papaye', 700, 'kg');
        $this->offer('legumes', 'Oignon', 400, 'kg');
        $this->offer('legumes', 'Semence oignon', 37500, 'kg');
        $this->offer('legumes', 'Gombo', 300, 'kg');
        $this->offer('legumes', 'Gombo', 500, 'kg', ['status' => 'sold']);
        $this->offer('cereales', 'Arachide', 475, 'tonne');
        $this->offer('cereales', 'Arachide', 500, 'kg');

        $this->assertTrue(BestDeals::get()->isEmpty());
        $this->get('/')->assertOk()->assertDontSee('Les moins chers du marché');
    }
}
