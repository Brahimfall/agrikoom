<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\PriceUnit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandPriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_label_says_total_only_when_the_description_shows_it(): void
    {
        $label = fn ($price, $unit, $description) => PriceUnit::label(new Listing(compact('price', 'unit', 'description')));

        $this->assertSame('au total', $label(360000000, 'hectare', "Terrain\n• Prix : 360 000 000 FCFA\n• Lieu : Notto"));
        $this->assertSame('au total', $label(8000000, 'm²', '• Prix : 8 000 000 FCFA'));
        $this->assertSame('au total', $label(60000000, 'hectare', '• Prix : 15 000 000 FCFA par hectare, soit 60 000 000 FCFA pour les 4 hectares'));
        $this->assertSame('/ hectare', $label(2000000, 'hectare', '• Prix : 2 000 000 FCFA par hectare'));
        $this->assertSame('/ m²', $label(30000, 'm²', '• Prix : 30 000 FCFA le m²'));
        $this->assertSame('/ hectare', $label(3000000, 'hectare', 'Bon champ près de la route.'));
        $this->assertSame('/ kg', $label(300, 'kg', '• Prix : 300 FCFA'));
        $this->assertSame('', $label(300, null, null));
    }

    public function test_site_cards_show_the_total_price(): void
    {
        $category = Category::create(['slug' => 'terrains', 'name' => 'Terrains', 'is_active' => true]);
        $seller = User::factory()->create();
        Listing::create([
            'user_id' => $seller->id, 'category_id' => $category->id, 'type' => 'offer', 'title' => 'Terrain à Notto',
            'product' => 'Terrain', 'description' => '• Prix : 360 000 000 FCFA', 'price' => 360000000, 'quantity' => 4.5,
            'unit' => 'hectare', 'location' => 'Notto', 'status' => 'active',
        ]);

        foreach (['/', route('products.index'), route('sellers.show', $seller)] as $url) {
            $this->get($url)->assertOk()->assertSee('au total')->assertDontSee('/ hectare');
        }
    }
}
