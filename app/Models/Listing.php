<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listing extends Model
{
    /** @use HasFactory<\Database\Factories\ListingFactory> */
    use HasFactory;

    /** Durée de visibilité d'une annonce, à la publication et à chaque renouvellement. */
    public const MONTHS_ONLINE = 3;

    protected $fillable = [
        'user_id',
        'category_id',
        'type',
        'title',
        'product',
        'description',
        'quantity',
        'unit',
        'price',
        'is_negotiable',
        'location',
        'available_from',
        'expires_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'price' => 'decimal:2',
            'is_negotiable' => 'boolean',
            'available_from' => 'date',
            'expires_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function photos()
    {
        return $this->hasMany(ListingPhoto::class)->orderBy('sort_order');
    }

    public function contactRequests()
    {
        return $this->hasMany(ContactRequest::class);
    }

    public function contactEvents()
    {
        return $this->hasMany(ContactEvent::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }

    public static function newExpiry(): \Illuminate\Support\Carbon
    {
        return now()->addMonthsNoOverflow(self::MONTHS_ONLINE);
    }

    /** Annonces arrivées à terme, même si leur statut enregistré est resté « active ». */
    public function scopeExpired($query)
    {
        return $query->where(function ($query) {
            $query->where('status', 'expired')
                ->orWhere(fn ($query) => $query->where('status', 'active')->where('expires_at', '<=', now()));
        });
    }

    /** Annonces encore en ligne qui disparaissent du site dans les 7 jours. */
    public function scopeExpiringSoon($query)
    {
        return $query->active()->where('expires_at', '<=', now()->addDays(7));
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->status === 'expired'
            || ($this->status === 'active' && $this->expires_at !== null && ! $this->expires_at->isFuture());
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->status === 'active' && ! $this->is_expired
            && $this->expires_at !== null && $this->expires_at->lte(now()->addDays(7));
    }

    public function getIsOfferAttribute(): bool
    {
        return $this->type === 'offer';
    }

    public function getIsAvailableImmediatelyAttribute(): bool
    {
        if (empty($this->available_from)) {
            return true;
        }

        try {
            $date = $this->available_from instanceof \DateTimeInterface
                ? $this->available_from
                : \Illuminate\Support\Carbon::parse($this->available_from);

            return $date->lte(today());
        } catch (\Throwable $e) {
            return true;
        }
    }
}
