<?php

namespace App\Support;

use App\Models\ContactEvent;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Chiffres du tableau de bord administrateur.
 *
 * Taux de clics = clics de contact sur les annonces ÷ vues de ces annonces, sur les mêmes jours.
 */
class DashboardStats
{
    public const PERIODS = ['today', 'week', 'month', 'year', 'all'];

    private Carbon $now;

    private ?Carbon $start;

    private string $period;

    public function __construct(string $period)
    {
        $this->period = in_array($period, self::PERIODS, true) ? $period : 'month';
        $this->now = Carbon::now();
        $this->start = match ($this->period) {
            'today' => $this->now->copy()->startOfDay(),
            'week' => $this->now->copy()->subDays(6)->startOfDay(),
            'month' => $this->now->copy()->subDays(29)->startOfDay(),
            'year' => $this->now->copy()->startOfYear(),
            'all' => null,
        };
    }

    public function toArray(): array
    {
        $events = ContactEvent::query()
            ->when($this->start, fn ($q) => $q->where('created_at', '>=', $this->start))
            ->get(['id', 'listing_id', 'channel', 'ip_address', 'created_at']);
        $signups = User::query()
            ->when($this->start, fn ($q) => $q->where('created_at', '>=', $this->start))
            ->get(['id', 'created_at', 'phone_verified_at']);

        $total = $events->count();
        $activeIds = Listing::query()->active()->pluck('id');
        $contacted = $events->pluck('listing_id')->filter()->unique()->intersect($activeIds)->count();

        return [
            'period' => $this->period,
            'contacts' => [
                'total' => $total,
                'previous' => $this->previous(ContactEvent::class),
                'visitors' => $events->pluck('ip_address')->filter()->unique()->count(),
            ],
            'rate' => $this->rate(),
            'reach' => [
                'contacted' => $contacted,
                'active' => $activeIds->count(),
                'percent' => self::percent($contacted, $activeIds->count()),
            ],
            'users' => [
                'period' => $signups->count(),
                'previous' => $this->previous(User::class),
                'verified' => $signups->whereNotNull('phone_verified_at')->count(),
                'total' => User::query()->count(),
            ],
            'channels' => collect(['whatsapp' => 'WhatsApp', 'phone' => 'Appels', 'form' => 'Formulaire'])
                ->map(function (string $label, string $key) use ($events, $total) {
                    $count = $events->where('channel', $key)->count();

                    return ['key' => $key, 'label' => $label, 'count' => $count, 'percent' => self::percent($count, $total)];
                })->values()->all(),
            'timeline' => $this->timeline($events, $signups),
            'updated_at' => $this->now->format('H:i'),
        ];
    }

    /** Annonces et filières, mesurées depuis la mise en service du compteur de vues. */
    public static function performance(): array
    {
        if (! ListingViews::available()) {
            return ['top' => collect(), 'silent' => collect(), 'categories' => collect()];
        }

        $listings = Listing::query()
            ->active()
            ->with('category:id,name')
            ->withCount(['contactEvents as clicks' => fn ($q) => $q->where('created_at', '>=', ListingViews::COUNTED_SINCE)])
            ->get()
            ->each(fn (Listing $l) => $l->setAttribute('rate', self::percent($l->clicks, (int) $l->views_count)));

        return [
            'top' => $listings->where('clicks', '>', 0)
                ->sortBy([['clicks', 'desc'], ['views_count', 'desc']])->take(6)->values(),
            'silent' => $listings->where('clicks', 0)->where('views_count', '>=', 5)
                ->sortByDesc('views_count')->take(6)->values(),
            'categories' => $listings->groupBy(fn (Listing $l) => $l->category?->name ?? 'Sans filière')
                ->map(fn (Collection $group, string $name) => (object) [
                    'name' => $name,
                    'listings' => $group->count(),
                    'views' => (int) $group->sum('views_count'),
                    'clicks' => (int) $group->sum('clicks'),
                    'rate' => self::percent((int) $group->sum('clicks'), (int) $group->sum('views_count')),
                ])->sortByDesc('views')->values(),
        ];
    }

    /** Pourcentage à une décimale, ou null quand il n'y a rien à diviser. */
    public static function percent(int $part, int $whole): ?float
    {
        return $whole > 0 ? round($part / $whole * 100, 1) : null;
    }

    /**
     * Si les vues datées couvrent toute la période, le taux porte sur la période.
     * Sinon il porte sur tout ce qui a été mesuré depuis la mise en service du compteur.
     */
    private function rate(): array
    {
        if ($this->start && ListingViews::dailyAvailable()) {
            $first = DB::table(ListingViews::DAILY_TABLE)->min('day');

            if ($first && Carbon::parse($first)->lt($this->start)) {
                $views = (int) DB::table(ListingViews::DAILY_TABLE)->where('day', '>=', $this->start->toDateString())->sum('views');

                return $this->rateRow('period', $this->start, $views);
            }
        }

        $since = Carbon::parse(ListingViews::COUNTED_SINCE)->startOfDay();
        $views = ListingViews::available() ? (int) Listing::query()->sum('views_count') : 0;

        return $this->rateRow('since', $since, $views);
    }

    private function rateRow(string $scope, Carbon $since, int $views): array
    {
        $clicks = ContactEvent::query()->whereNotNull('listing_id')->where('created_at', '>=', $since)->count();

        return [
            'scope' => $scope,
            'since' => $since->format('d/m/Y'),
            'clicks' => $clicks,
            'views' => $views,
            'percent' => self::percent($clicks, $views),
        ];
    }

    /** Même durée juste avant, arrêtée à la même heure, pour une comparaison équitable. */
    private function previous(string $model): ?int
    {
        $days = ['today' => 1, 'week' => 7, 'month' => 30][$this->period] ?? null;
        if ($days === null) {
            return null;
        }

        return $model::query()
            ->where('created_at', '>=', $this->start->copy()->subDays($days))
            ->where('created_at', '<=', $this->now->copy()->subDays($days))
            ->count();
    }

    private function timeline(Collection $events, Collection $signups): array
    {
        [$key, $slots] = match ($this->period) {
            'today' => ['Y-m-d H', collect(range(0, 23))->map(fn ($h) => $this->start->copy()->addHours($h))],
            'week' => ['Y-m-d', collect(range(0, 6))->map(fn ($d) => $this->start->copy()->addDays($d))],
            'month' => ['Y-m-d', collect(range(0, 29))->map(fn ($d) => $this->start->copy()->addDays($d))],
            default => ['Y-m', $this->months($events, $signups)],
        };

        $contacts = $events->countBy(fn ($e) => $e->created_at->format($key));
        $users = $signups->countBy(fn ($u) => $u->created_at->format($key));

        return $slots->map(fn (Carbon $slot) => [
            'label' => match ($this->period) {
                'today' => $slot->format('H').'h',
                'week' => $slot->translatedFormat('D d'),
                'month' => $slot->format('d/m'),
                default => $slot->translatedFormat('M Y'),
            },
            'contacts' => $contacts->get($slot->format($key), 0),
            'users' => $users->get($slot->format($key), 0),
        ])->all();
    }

    /** Du premier mois avec des données (ou janvier) au mois en cours, sans mois oublié ni doublé. */
    private function months(Collection $events, Collection $signups): Collection
    {
        $first = $this->start ?? collect([$events->min('created_at'), $signups->min('created_at')])->filter()->min() ?? $this->now;
        $month = Carbon::parse($first)->startOfMonth();
        $slots = collect();
        while ($month->lte($this->now)) {
            $slots->push($month->copy());
            $month->addMonth();
        }

        return $slots;
    }
}
