<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ListingPhoto extends Model
{
    /** @use HasFactory<\Database\Factories\ListingPhotoFactory> */
    use HasFactory;

    protected $fillable = [
        'listing_id',
        'path',
        'sort_order',
    ];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    /**
     * Efface le fichier image, sauf s'il est partagé : images de démonstration
     * ou fichier encore utilisé par une autre photo.
     */
    public function deleteFileIfUnused(): void
    {
        if (str_starts_with($this->path, 'listings/demo/')) {
            return;
        }

        if (static::query()->where('path', $this->path)->whereKeyNot($this->getKey())->exists()) {
            return;
        }

        Storage::disk('public')->delete($this->path);
    }
}
