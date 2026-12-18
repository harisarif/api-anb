<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Property extends Model
{
    public const STATUSES = [
        'pending' => 'Pending review',
        'published' => 'Published',
        'draft' => 'Draft',
        'rejected' => 'Rejected',
    ];

    public const PURPOSES = [
        'offplan' => 'Off-plan',
        'sale' => 'For sale',
        'rent' => 'For rent',
    ];

    public const TYPES = [
        'apartment' => 'Apartment',
        'villa' => 'Villa',
        'townhouse' => 'Townhouse',
        'penthouse' => 'Penthouse',
        'land' => 'Land / plot',
        'office' => 'Office',
        'retail' => 'Shop / retail',
        'other' => 'Other',
    ];

    protected $fillable = [
        'title', 'slug', 'purpose', 'type', 'location', 'address', 'price',
        'bedrooms', 'bathrooms', 'area_sqft', 'description', 'permit_number', 'featured',
        'developer', 'handover', 'payment_plan',
        'status', 'source', 'published_at',
        'owner_name', 'owner_phone', 'owner_email', 'owner_notes', 'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'area_sqft' => 'integer',
            'featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function isOffplan(): bool
    {
        return $this->purpose === 'offplan';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function coverUrl(): ?string
    {
        return $this->images->first()?->url();
    }

    public function purposeLabel(): string
    {
        return self::PURPOSES[$this->purpose] ?? ucfirst((string) $this->purpose);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst((string) $this->type);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function bedroomsLabel(): ?string
    {
        if ($this->bedrooms === null) {
            return null;
        }

        return $this->bedrooms === 0 ? 'Studio' : $this->bedrooms.' bed';
    }

    public function priceLabel(): ?string
    {
        if (! $this->price) {
            return null;
        }

        $prefix = $this->purpose === 'offplan' ? 'From AED ' : 'AED ';

        return $prefix.number_format($this->price).($this->purpose === 'rent' ? ' / year' : '');
    }

    /** e.g. "2 bed apartment in Dubai Marina" — used when the owner form has no title. */
    public static function makeTitle(array $data): string
    {
        $type = strtolower(self::TYPES[$data['type']] ?? 'property');
        $beds = $data['bedrooms'] ?? null;

        $lead = match (true) {
            $beds === null || $beds === '' => ucfirst($type),
            (int) $beds === 0 => 'Studio '.$type,
            default => ((int) $beds).' bed '.$type,
        };

        if (($data['purpose'] ?? null) === 'offplan') {
            $lead = 'Off-plan '.lcfirst($lead);
        }

        return Str::limit($lead.' in '.trim($data['location']), 190, '');
    }

    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'property';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
