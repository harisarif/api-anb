<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Public view of a property. Owner contact details and admin notes are never included.
 */
class PropertyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'purpose' => $this->purpose,
            'purpose_label' => $this->purposeLabel(),
            'type' => $this->type,
            'type_label' => $this->typeLabel(),
            'location' => $this->location,
            'price' => $this->price,
            'price_label' => $this->priceLabel(),
            'bedrooms' => $this->bedrooms,
            'bedrooms_label' => $this->bedroomsLabel(),
            'bathrooms' => $this->bathrooms,
            'area_sqft' => $this->area_sqft,
            'featured' => $this->featured,
            'permit_number' => $this->permit_number,
            'developer' => $this->developer,
            'handover' => $this->handover,
            'payment_plan' => $this->payment_plan,
            'cover_image_url' => $this->whenLoaded('images', fn () => $this->coverUrl()),
            'images' => $this->whenLoaded('images', fn () => $this->images->map->url()->values()),
            'description' => $this->when($request->routeIs('api.properties.show'), $this->description),
            'address' => $this->when($request->routeIs('api.properties.show'), $this->address),
            'published_at' => $this->published_at?->toIso8601String(),
        ];
    }
}
