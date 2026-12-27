<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactRequest;
use App\Models\Listing;
use App\Models\User;
use App\Support\Phone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class MarketplaceTrustTest extends TestCase
{
    use RefreshDatabase;

    private function listing(User $owner): Listing
    {
        $category = Category::firstOrCreate(['slug' => 'legumes'], ['name' => 'Legumes', 'is_active' => true]);

        return Listing::create([
            'user_id' => $owner->id, 'category_id' => $category->id, 'type' => 'offer', 'title' => 'Oignon de Potou',
            'product' => 'Oignon', 'unit' => 'kg', 'location' => 'Louga', 'status' => 'active',
            'available_from' => now(), 'expires_at' => now()->addDays(30),
        ]);
    }

    public function test_phone_numbers_get_the_senegal_prefix(): void
    {
        $this->assertSame('221771234567', Phone::whatsapp('77 123 45 67'));
        $this->assertSame('221771234567', Phone::whatsapp('+221 77 123 45 67'));
        $this->assertSame('221771234567', Phone::whatsapp('00221771234567'));
        $this->assertSame('+221338001122', Phone::tel('33 800 11 22'));
        $this->assertSame('33612345678', Phone::whatsapp('+33 6 12 34 56 78'));
        $this->assertSame('', Phone::whatsapp(null));
    }

    public function test_listing_page_links_whatsapp_with_prefix_and_shows_seller_page(): void
    {
        $owner = User::factory()->create(['phone' => '771234567']);
        $listing = $this->listing($owner);

        $this->get(route('listings.show', $listing))
            ->assertOk()
            ->assertSee('https://wa.me/221771234567', false)
            ->assertSee(route('sellers.show', $owner), false)
            ->assertSee('Signaler')
            ->assertDontSee('Telephone verifie');

        $this->get(route('sellers.show', $owner))->assertOk()->assertSee('Oignon de Potou');
    }

    public function test_guest_can_send_a_contact_request(): void
    {
        $owner = User::factory()->create(['phone' => '771234567']);
        $listing = $this->listing($owner);

        $this->post(route('listings.contact', $listing), [
            'buyer_name' => 'Moussa Diop', 'buyer_phone' => '76 555 44 33', 'message' => '2 tonnes svp',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertDatabaseHas('contact_requests', ['listing_id' => $listing->id, 'buyer_name' => 'Moussa Diop', 'buyer_id' => null]);
        $this->assertDatabaseHas('contact_events', ['listing_id' => $listing->id, 'channel' => 'form']);

        $this->actingAs($owner)->get(route('contact-requests.index'))
            ->assertOk()->assertSee('Moussa Diop')->assertSee('https://wa.me/221765554433', false);
    }

    public function test_guest_request_requires_name_and_phone_and_ignores_bots(): void
    {
        $listing = $this->listing(User::factory()->create());

        $this->post(route('listings.contact', $listing), ['message' => 'Bonjour'])
            ->assertSessionHasErrors(['buyer_name', 'buyer_phone']);

        $this->post(route('listings.contact', $listing), ['buyer_name' => 'Bot', 'buyer_phone' => '770000000', 'website' => 'spam'])
            ->assertRedirect();

        $this->assertSame(0, ContactRequest::count());
    }

    public function test_views_are_counted_and_shown_to_the_seller(): void
    {
        Cache::flush();
        $owner = User::factory()->create();
        $listing = $this->listing($owner);

        $this->withHeader('User-Agent', 'Mozilla/5.0')->get(route('listings.show', $listing))->assertOk();
        $this->withHeader('User-Agent', 'Mozilla/5.0')->get(route('listings.show', $listing))->assertOk();
        $this->assertSame(1, (int) $listing->fresh()->views_count);

        $this->actingAs($owner)->get(route('listings.mine'))->assertOk()->assertSee('1 vue')->assertSee('WhatsApp : 0');
    }

    public function test_public_api_does_not_expose_phone_numbers(): void
    {
        $owner = User::factory()->create(['phone' => '771234567']);
        $this->listing($owner);

        $this->getJson('/api/listings')->assertOk()->assertDontSee('771234567');
    }

    public function test_seller_sees_expired_and_soon_expired_listings(): void
    {
        $owner = User::factory()->create();
        foreach (['Tracteur bleu' => [-2, 'active'], 'Riz local' => [-9, 'expired'], 'Gombo frais' => [3, 'active'], 'Mangue verte' => [20, 'active'], 'Oignon vendu' => [-4, 'sold']] as $title => [$days, $status]) {
            $this->listing($owner)->update(['title' => $title, 'expires_at' => now()->addDays($days), 'status' => $status]);
        }
        $this->listing(User::factory()->create())->update(['title' => 'Annonce du voisin', 'expires_at' => now()->subDay()]);

        $this->actingAs($owner)->get(route('listings.mine'))->assertOk()
            ->assertSee('2 expirées, invisibles sur le site')->assertSee('1 expire dans moins de 7 jours')
            ->assertSee('Expirée')->assertSee('Vendue')->assertDontSee('Annonce du voisin');
        $this->get(route('listings.mine', ['status' => 'expired']))->assertOk()
            ->assertSee('Tracteur bleu')->assertSee('Riz local')->assertDontSee('Gombo frais')->assertDontSee('Oignon vendu')->assertDontSee('En ligne');
        $this->get(route('listings.mine', ['status' => 'soon']))->assertOk()
            ->assertSee('Gombo frais')->assertDontSee('Mangue verte')->assertDontSee('Tracteur bleu');

        $listing = $owner->listings()->where('title', 'Tracteur bleu')->first();
        $this->patch(route('listings.renew', $listing))->assertRedirect();
        $this->assertFalse($listing->fresh()->is_expired);
        $this->assertTrue($listing->fresh()->expires_at->isSameDay(now()->addMonthsNoOverflow(3)));
        $this->get(route('listings.mine'))->assertSee('Renouveler (3 mois)');
        $this->get(route('listings.mine'))->assertSee('1 expirée, invisible sur le site');
    }
}
