<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactEvent;
use App\Models\Listing;
use App\Models\User;
use App\Support\ListingViews;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_can_view_dashboard_metrics(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'phone_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Tableau de bord');
        $response->assertSee('Taux de clics des annonces');
        $response->assertSee('Vendeurs à vérifier');
    }

    private const PHONE = ['HTTP_USER_AGENT' => 'Mozilla/5.0 (Linux; Android 14) Chrome/130 Mobile'];

    private function listing(): Listing
    {
        $category = Category::query()->firstOrCreate(['slug' => 'legumes'], ['name' => 'Legumes', 'is_active' => true]);

        return Listing::create([
            'user_id' => User::factory()->create()->id, 'category_id' => $category->id, 'type' => 'offer',
            'title' => 'Oignons', 'product' => 'Oignon', 'description' => 'Oignons en sacs', 'quantity' => 1,
            'unit' => 'sac', 'price' => 1000, 'location' => 'Dakar', 'status' => 'active',
        ]);
    }

    private function stats(string $period = 'month'): array
    {
        return $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->getJson(route('admin.dashboard.stats', ['period' => $period]))->assertOk()->json();
    }

    private function click(Listing $listing, $at, string $channel = 'whatsapp'): void
    {
        $e = new ContactEvent(['listing_id' => $listing->id, 'seller_id' => $listing->user_id, 'channel' => $channel, 'ip_address' => '10.0.0.1']);
        $e->created_at = $at;
        $e->save();
    }

    public function test_rate_is_clicks_divided_by_views_since_the_counter_started(): void
    {
        $this->travelTo('2026-12-24 12:00:00');
        ListingViews::available();
        $listing = $this->listing();
        Listing::query()->whereKey($listing->id)->update(['views_count' => 200]);
        $this->click($listing, '2026-12-05 10:00:00');
        $this->click($listing, '2026-12-19 10:00:00');
        $this->click($listing, '2026-12-20 10:00:00', 'phone');

        $s = $this->stats();

        $this->assertSame(3, $s['contacts']['total']);
        $this->assertSame(['since', 2, 200], [$s['rate']['scope'], $s['rate']['clicks'], $s['rate']['views']]);
        $this->assertEquals(1.0, $s['rate']['percent']);
        $this->assertEquals(100, $s['reach']['percent']);
        $this->assertSame(3, array_sum(array_column($s['timeline'], 'contacts')));
    }

    public function test_rate_follows_the_period_once_views_are_dated(): void
    {
        $this->travelTo('2027-02-10 12:00:00');
        ListingViews::available();
        ListingViews::dailyAvailable();
        $listing = $this->listing();
        foreach (['2027-01-01' => 100, '2027-02-08' => 30, '2027-02-10' => 20] as $day => $views) {
            DB::table(ListingViews::DAILY_TABLE)->insert(['listing_id' => $listing->id, 'day' => $day, 'views' => $views]);
        }
        $this->click($listing, '2027-01-02 10:00:00');
        $this->click($listing, '2027-02-08 10:00:00');

        $s = $this->stats('week');

        $this->assertSame(['period', 1, 50], [$s['rate']['scope'], $s['rate']['clicks'], $s['rate']['views']]);
        $this->assertEquals(2.0, $s['rate']['percent']);
    }

    public function test_year_timeline_has_no_missing_or_repeated_month_on_the_31st(): void
    {
        $this->travelTo('2026-12-31 12:00:00');

        $labels = array_column($this->stats('year')['timeline'], 'label');

        $this->assertCount(12, $labels);
        $this->assertCount(12, array_unique($labels));
    }

    public function test_empty_platform_shows_no_rate_and_no_error(): void
    {
        foreach (['today', 'week', 'month', 'year', 'all', 'nimporte'] as $period) {
            $this->assertNull($this->stats($period)['rate']['percent']);
        }
    }

    public function test_click_is_counted_once_per_visitor_and_adds_a_dated_view(): void
    {
        $listing = $this->listing();
        $url = route('listings.track-contact', $listing).'?channel=whatsapp';

        $this->withServerVariables(self::PHONE)->postJson($url)->assertJson(['status' => 'tracked']);
        $this->withServerVariables(self::PHONE)->postJson($url)->assertJson(['status' => 'duplicate']);

        $this->assertSame(1, ContactEvent::count());
        $this->assertSame(1, (int) $listing->fresh()->views_count);
        $this->assertSame(1, (int) DB::table(ListingViews::DAILY_TABLE)->sum('views'));
    }

    public function test_team_owner_and_bots_are_not_counted(): void
    {
        $listing = $this->listing();
        $url = route('listings.track-contact', $listing);

        $this->withServerVariables(['HTTP_USER_AGENT' => 'Googlebot/2.1'])->postJson($url)->assertJson(['status' => 'ignored']);
        $this->withServerVariables(self::PHONE)->actingAs($listing->user)->postJson($url)->assertJson(['status' => 'ignored']);
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->postJson($url)->assertJson(['status' => 'ignored']);
        $this->actingAs($admin)->get(route('listings.show', $listing))->assertOk();

        $this->assertSame(0, ContactEvent::count());
        $this->assertSame(0, (int) $listing->fresh()->views_count);
    }

    public function test_click_from_seller_page_is_counted(): void
    {
        $listing = $this->listing();

        $this->withServerVariables(self::PHONE)->postJson(route('sellers.track-contact', $listing->user).'?channel=phone')->assertJson(['status' => 'tracked']);

        $this->assertDatabaseHas('contact_events', ['seller_id' => $listing->user_id, 'listing_id' => null, 'channel' => 'phone']);
    }
}
