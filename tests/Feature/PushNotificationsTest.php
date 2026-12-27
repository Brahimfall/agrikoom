<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\PushNotifications;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PushNotificationsTest extends TestCase
{
    use RefreshDatabase;

    private const URL = 'https://fcm.googleapis.com/fcm/send/abc';

    private function listing(string $title): void
    {
        $category = Category::firstOrCreate(['slug' => 'legumes'], ['name' => 'Légumes', 'is_active' => true]);
        Listing::create(['user_id' => User::factory()->create()->id, 'category_id' => $category->id, 'type' => 'offer',
            'title' => $title, 'product' => 'Oignon', 'price' => 500, 'location' => 'Dakar', 'status' => 'active']);
    }

    private function visit(): void
    {
        Cache::forget('push.tick');
        $this->get('/qui-sommes-nous')->assertOk();
    }

    public function test_only_browser_push_servers_are_accepted(): void
    {
        foreach (['http://fcm.googleapis.com/a', 'https://127.0.0.1/a', 'https://fcm.googleapis.com.pirate.sn/a', 'https://fcm.googleapis.com:8080/a', 'https://x@fcm.googleapis.com/a', ''] as $bad) {
            $this->postJson('/notifications/abonnement', ['endpoint' => $bad])->assertStatus(422);
        }
        $this->postJson('/notifications/abonnement', ['endpoint' => [self::URL]])->assertStatus(422);
        foreach ([self::URL, 'https://updates.push.services.mozilla.com/wpush/v2/a', 'https://web.push.apple.com/a', 'https://wns2-par02p.notify.windows.com/w/?token=a'] as $ok) {
            $this->postJson('/notifications/abonnement', ['endpoint' => $ok])->assertOk();
        }
        $this->postJson('/notifications/abonnement', ['endpoint' => self::URL])->assertOk();
        $this->assertSame(4, DB::table('push_subscriptions')->count());
        $this->postJson('/notifications/desabonnement', ['endpoint' => self::URL])->assertOk();
        $this->assertSame(3, DB::table('push_subscriptions')->count());
    }

    public function test_one_signed_message_a_day_and_only_when_there_is_news(): void
    {
        Http::fake(['*' => Http::response('', 201)]);
        $this->travelTo('2026-12-27 21:00:00');
        $this->postJson('/notifications/abonnement', ['endpoint' => self::URL])->assertOk();
        $this->travelTo('2026-12-27 23:00:00');
        $this->listing('Oignon violet');
        $this->listing('Tracteur');
        $this->visit();
        Http::assertNothingSent();

        $this->travelTo('2026-12-28 09:00:00');
        $this->visit();
        $this->visit();
        Http::assertSentCount(1);
        $this->getJson('/notifications/derniere')->assertJson(['title' => '2 nouvelles annonces sur Agrikoom', 'body' => 'Tracteur, Oignon violet', 'url' => '/produits']);

        // Signature vérifiable avec la clé publique donnée aux navigateurs.
        $header = Http::recorded()[0][0]->header('Authorization')[0];
        $this->assertSame(1, preg_match('/^vapid t=([\w-]+\.[\w-]+)\.([\w-]+), k=([\w-]+)$/', $header, $m));
        $this->assertSame($this->getJson('/notifications/cle')->json('cle'), $m[3]);
        $raw = fn ($v) => base64_decode(strtr($v, '-_', '+/'));
        $int = fn ($n) => ord(($n = ltrim($n, "\0"))[0]) > 127 ? "\0".$n : $n;
        [$r, $s] = array_map($int, str_split($raw($m[2]), 32));
        $der = "\x02".chr(strlen($r)).$r."\x02".chr(strlen($s)).$s;
        $pem = "-----BEGIN PUBLIC KEY-----\n".base64_encode(hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200').$raw($m[3]))."\n-----END PUBLIC KEY-----";
        $this->assertSame(1, openssl_verify($m[1], "\x30".chr(strlen($der)).$der, $pem, OPENSSL_ALGO_SHA256));

        $this->listing('Riz');
        $this->travelTo('2026-12-28 15:00:00');
        $this->visit();
        Http::assertSentCount(1);
        $this->travelTo('2026-12-29 09:00:00');
        $this->visit();
        Http::assertSentCount(2);
        $this->travelTo('2026-12-30 09:00:00');
        $this->visit();
        Http::assertSentCount(2);
    }

    public function test_expired_subscriptions_are_removed(): void
    {
        Http::fake(['*' => Http::response('', 410)]);
        $this->travelTo('2026-12-28 09:00:00');
        $this->postJson('/notifications/abonnement', ['endpoint' => self::URL])->assertOk();
        $this->travelTo('2026-12-28 09:30:00');
        $this->listing('Mil');
        $this->travelTo('2026-12-28 10:00:00');
        $this->visit();
        Http::assertSentCount(1);
        $this->assertSame(0, DB::table(PushNotifications::TABLE)->count());
    }
}
