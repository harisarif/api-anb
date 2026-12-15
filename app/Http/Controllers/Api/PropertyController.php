<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /**
     * GET /api/properties
     *   ?purpose=sale|rent  &type=villa  &location=marina  &min_beds=2
     *   &min_price=500000  &max_price=2000000  &featured=1
     *   &sort=newest|price_asc|price_desc  &page=1  &per_page=12
     */
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 12), 1), 50);

        $query = Property::published()->with('images');

        if (array_key_exists((string) $request->query('purpose'), Property::PURPOSES)) {
            $query->where('purpose', $request->query('purpose'));
        }
        if (array_key_exists((string) $request->query('type'), Property::TYPES)) {
            $query->where('type', $request->query('type'));
        }
        if ($location = trim((string) $request->query('location', ''))) {
            $query->where('location', 'like', "%{$location}%");
        }
        if ($request->filled('min_beds')) {
            $query->where('bedrooms', '>=', (int) $request->query('min_beds'));
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->query('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->query('max_price'));
        }
        if ($request->boolean('featured')) {
            $query->where('featured', true);
        }

        match ($request->query('sort')) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->orderByDesc('featured')->orderByDesc('published_at'),
        };

        return PropertyResource::collection($query->paginate($perPage)->withQueryString());
    }

    /** GET /api/properties/{slug} */
    public function show(string $slug)
    {
        $property = Property::published()->with('images')->where('slug', $slug)->firstOrFail();

        return new PropertyResource($property);
    }
}
