<?php

namespace App\Support;

use App\Models\Article;
use App\Models\JobOffer;
use App\Models\Listing;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Notifications des visiteurs qui les ont acceptées (standard Web Push, sans service payant).
 * Chrome passe par les serveurs de Google, Firefox par Mozilla, Safari par Apple.
 *
 * Rien à lancer sur l'hébergement : tables et clés se créent au premier besoin, et l'envoi part
 * après la réponse à une visite. Au plus un message par jour, et seulement s'il y a du nouveau.
 * Le message envoyé est vide : le téléphone vient lire le texte à l'adresse /notifications/derniere.
 */
class PushNotifications
{
    public const TABLE = 'push_subscriptions';

    public const STATE = 'push_state';

    /** Heures d'envoi, à Dakar (UTC). */
    public const FROM_HOUR = 8;

    public const TO_HOUR = 20;

    private const BATCH = 100;

    /** Seuls les serveurs de notification des navigateurs sont acceptés comme destination. */
    private const HOSTS = '/^(fcm\.googleapis\.com|([a-z0-9-]+\.)*push\.services\.mozilla\.com|([a-z0-9-]+\.)+notify\.windows\.com|([a-z0-9-]+\.)*push\.apple\.com)$/';

    public static function available(): bool
    {
        try {
            return Cache::rememberForever('schema.push_notifications', function () {
                if (! Schema::hasTable(self::TABLE)) {
                    Schema::create(self::TABLE, function (Blueprint $table) {
                        $table->id();
                        $table->char('hash', 64)->unique();
                        $table->text('endpoint');
                        $table->unsignedBigInteger('last_message')->default(0)->index();
                        $table->timestamp('created_at')->nullable();
                    });
                }
                if (! Schema::hasTable(self::STATE)) {
                    Schema::create(self::STATE, function (Blueprint $table) {
                        $table->string('name', 40)->primary();
                        $table->text('value');
                    });
                }

                return true;
            });
        } catch (\Throwable $e) {
            Log::warning('Notifications indisponibles : '.$e->getMessage());

            return false;
        }
    }

    public static function validEndpoint(string $endpoint): bool
    {
        $url = parse_url($endpoint);

        return is_array($url) && strlen($endpoint) <= 2000
            && ($url['scheme'] ?? '') === 'https'
            && ! isset($url['port']) && ! isset($url['user'])
            && preg_match(self::HOSTS, strtolower($url['host'] ?? '')) === 1;
    }

    public static function subscribe(string $endpoint): void
    {
        // Le nouvel abonné ne reçoit que les messages suivants.
        DB::table(self::TABLE)->insertOrIgnore([
            'hash' => hash('sha256', $endpoint),
            'endpoint' => $endpoint,
            'last_message' => (int) (static::message()['id'] ?? 0),
            'created_at' => now(),
        ]);
        DB::table(self::STATE)->insertOrIgnore(['name' => 'since', 'value' => now()->toDateTimeString()]);
    }

    public static function unsubscribe(string $endpoint): void
    {
        DB::table(self::TABLE)->where('hash', hash('sha256', $endpoint))->delete();
    }

    /** Dernier message composé : id, title, body, url, at. */
    public static function message(): ?array
    {
        return json_decode((string) static::state('message'), true) ?: null;
    }

    /** Clé publique au format attendu par les navigateurs. */
    public static function publicKey(): string
    {
        $ec = openssl_pkey_get_details(static::privateKey())['ec'];

        return static::b64("\x04".str_pad($ec['x'], 32, "\0", STR_PAD_LEFT).str_pad($ec['y'], 32, "\0", STR_PAD_LEFT));
    }

    /** Appelé après la réponse à une visite. */
    public static function tick(): void
    {
        try {
            if (! Cache::add('push.tick', 1, 60) || ! static::available()) {
                return;
            }
            if (now()->hour < self::FROM_HOUR || now()->hour >= self::TO_HOUR || ! DB::table(self::TABLE)->exists()) {
                return;
            }
            static::compose();
            static::send();
        } catch (\Throwable $e) {
            Log::warning('Envoi des notifications : '.$e->getMessage());
        }
    }

    /** Prépare le message du jour s'il y a du nouveau. */
    private static function compose(): void
    {
        $last = static::message();
        if ($last && substr($last['at'], 0, 10) === now()->toDateString()) {
            return;
        }
        $since = static::state('since') ?? now()->toDateTimeString();
        // Une seconde de recul : une annonce créée pendant le calcul sera comptée la prochaine fois.
        $until = now()->subSecond()->toDateTimeString();

        $listings = Listing::query()->active()->where('created_at', '>', $since)->where('created_at', '<=', $until);
        $nl = (clone $listings)->count();
        $jobs = JobOffer::query()->active()->where('created_at', '>', $since)->where('created_at', '<=', $until);
        $nj = (clone $jobs)->count();
        $articles = Article::query()->where('status', 'published')
            ->whereRaw('COALESCE(published_at, created_at) > ?', [$since])
            ->whereRaw('COALESCE(published_at, created_at) <= ?', [$until]);
        $article = (clone $articles)->latest('id')->first();
        if (! $nl && ! $nj && ! $article) {
            return;
        }

        $count = fn (int $n, string $one, string $many) => $n > 1 ? "$n $many" : "1 $one";
        if ($nl) {
            $titles = (clone $listings)->latest('id')->limit(3)->pluck('title')->map(fn ($t) => str($t)->limit(40))->implode(', ');
            $message = $nl === 1
                ? ['title' => 'Nouvelle annonce sur Agrikoom', 'body' => $titles, 'url' => '/annonces/'.(clone $listings)->value('id')]
                : ['title' => "$nl nouvelles annonces sur Agrikoom", 'body' => $titles, 'url' => '/produits'];
            if ($nj) {
                $message['body'] .= '. Et '.$count($nj, "offre d'emploi", "offres d'emploi").'.';
            }
        } elseif ($nj) {
            $job = (clone $jobs)->latest('id')->first();
            $message = $nj === 1
                ? ['title' => "Nouvelle offre d'emploi", 'body' => $job->title.', '.$job->company, 'url' => '/emplois/'.$job->slug]
                : ['title' => "$nj nouvelles offres d'emploi", 'body' => $job->title.' et d\'autres postes agricoles.', 'url' => '/emplois'];
        } else {
            $message = ['title' => 'Nouveau conseil agricole', 'body' => $article->title, 'url' => '/blog/'.$article->slug];
        }

        static::put('message', json_encode(['id' => (int) ($last['id'] ?? 0) + 1, 'at' => now()->toDateTimeString()] + $message, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE));
        static::put('since', $until);
    }

    /** Envoie par lots ; la visite suivante continue s'il reste des abonnés. */
    private static function send(): void
    {
        $message = static::message();
        if (! $message || substr($message['at'], 0, 10) !== now()->toDateString()) {
            return;
        }
        $rows = DB::table(self::TABLE)->where('last_message', '<', $message['id'])->orderBy('id')->limit(self::BATCH)->get();
        if ($rows->isEmpty()) {
            return;
        }
        // Marqués avant l'envoi : personne ne reçoit deux fois le même message.
        DB::table(self::TABLE)->whereIn('id', $rows->pluck('id'))->update(['last_message' => $message['id']]);

        $key = static::privateKey();
        $public = static::publicKey();
        $auth = [];
        foreach ($rows->pluck('endpoint') as $endpoint) {
            $host = parse_url($endpoint, PHP_URL_HOST);
            $auth[$host] ??= 'vapid t='.static::jwt('https://'.$host, $key).', k='.$public;
        }
        $responses = Http::pool(fn (Pool $pool) => $rows->map(
            fn ($row) => $pool->as((string) $row->id)->timeout(10)->connectTimeout(5)->withoutRedirecting()
                ->withHeaders(['Authorization' => $auth[parse_url($row->endpoint, PHP_URL_HOST)], 'TTL' => '43200', 'Urgency' => 'normal'])
                ->withBody('', 'application/octet-stream')
                ->post($row->endpoint)
        )->all());

        // 404 et 410 : le visiteur a retiré son accord ou désinstallé son navigateur.
        $gone = $rows->pluck('id')->filter(fn ($id) => ($r = $responses[(string) $id] ?? null) instanceof Response && in_array($r->status(), [404, 410], true));
        DB::table(self::TABLE)->whereIn('id', $gone)->delete();

        $failed = collect($responses)->reject(fn ($r) => $r instanceof Response && ($r->successful() || in_array($r->status(), [404, 410], true)));
        if ($failed->isNotEmpty()) {
            $first = $failed->first();
            Log::warning('Notifications non remises : '.$failed->count().' ('.($first instanceof Response ? $first->status() : 'réseau').')');
        }
    }

    /** Clé privée, créée une seule fois et gardée chiffrée. La changer annulerait tous les abonnements. */
    private static function privateKey(): \OpenSSLAsymmetricKey
    {
        $stored = static::state('key');
        if ($stored === null) {
            $new = openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_EC, 'curve_name' => 'prime256v1']);
            if (! $new || ! openssl_pkey_export($new, $pem)) {
                throw new \RuntimeException('clé impossible à créer');
            }
            DB::table(self::STATE)->insertOrIgnore(['name' => 'key', 'value' => Crypt::encryptString($pem)]);
            $stored = static::state('key');
        }

        return openssl_pkey_get_private(Crypt::decryptString($stored));
    }

    /** Jeton signé (ES256) qui prouve au serveur de notification que l'envoi vient d'Agrikoom. */
    private static function jwt(string $audience, \OpenSSLAsymmetricKey $key): string
    {
        $data = static::b64('{"typ":"JWT","alg":"ES256"}').'.'.static::b64(json_encode([
            'aud' => $audience,
            'exp' => now()->addHours(12)->timestamp,
            'sub' => 'mailto:'.config('agrikoom_app.email', 'agrikoomsn@gmail.com'),
        ], JSON_UNESCAPED_SLASHES));
        openssl_sign($data, $der, $key, OPENSSL_ALGO_SHA256);

        // OpenSSL rend la signature en DER ; le jeton attend r et s, 32 octets chacun.
        $r = substr($der, 4, ord($der[3]));
        $s = substr($der, 6 + ord($der[3]));
        $fixed = fn (string $n) => str_pad(ltrim($n, "\0"), 32, "\0", STR_PAD_LEFT);

        return $data.'.'.static::b64($fixed($r).$fixed($s));
    }

    private static function b64(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private static function state(string $name): ?string
    {
        return DB::table(self::STATE)->where('name', $name)->value('value');
    }

    private static function put(string $name, string $value): void
    {
        DB::table(self::STATE)->updateOrInsert(['name' => $name], ['value' => $value]);
    }
}
