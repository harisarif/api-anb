<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Support\PropertyPhotos;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $status = array_key_exists((string) $status, Property::STATUSES) ? $status : null;
        $search = trim((string) $request->query('search', ''));

        $properties = Property::query()
            ->with('images')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%")
                        ->orWhere('owner_phone', 'like', "%{$search}%");
                });
            })
            // pending requests first, then newest
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Property::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.properties.index', compact('properties', 'status', 'search', 'counts'));
    }

    public function create()
    {
        return view('admin.properties.form', [
            'property' => new Property([
                'status' => 'published',
                'purpose' => 'sale',
                'type' => 'apartment',
                'source' => 'admin',
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['slug'] = Property::uniqueSlug(($data['slug'] ?? null) ?: $data['title']);
        $data['source'] = 'admin';
        $data['featured'] = $request->boolean('featured');
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $property = Property::create($data);
        PropertyPhotos::add($property, $request->file('photos', []));

        return redirect()->route('admin.properties.edit', $property)->with('status', 'Property created.');
    }

    public function edit(Property $property)
    {
        $property->load('images');

        return view('admin.properties.form', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $data = $this->validated($request, $property);

        $data['slug'] = Property::uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $property->id);
        $data['featured'] = $request->boolean('featured');

        if ($data['status'] === 'published' && ! $property->published_at) {
            $data['published_at'] = now();
        }

        $property->update($data);

        PropertyPhotos::remove($property, $request->input('delete_images', []));
        PropertyPhotos::add($property, $request->file('photos', []));

        if ($request->filled('cover_image')) {
            PropertyPhotos::makeCover($property, (int) $request->input('cover_image'));
        }

        return redirect()->route('admin.properties.edit', $property)->with('status', 'Property saved.');
    }

    public function destroy(Property $property)
    {
        PropertyPhotos::removeAll($property);
        $property->delete();

        return redirect()->route('admin.properties.index')->with('status', 'Property deleted.');
    }

    public function approve(Property $property)
    {
        $property->update([
            'status' => 'published',
            'published_at' => $property->published_at ?? now(),
        ]);

        return back()->with('status', "\"{$property->title}\" is now live on the website.");
    }

    public function reject(Property $property)
    {
        $property->update(['status' => 'rejected']);

        return back()->with('status', "\"{$property->title}\" was rejected and stays hidden.");
    }

    private function validated(Request $request, ?Property $property = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'purpose' => ['required', Rule::in(array_keys(Property::PURPOSES))],
            'type' => ['required', Rule::in(array_keys(Property::TYPES))],
            'location' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'integer', 'min:0', 'max:99999999999'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'area_sqft' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'description' => ['nullable', 'string', 'max:20000'],
            'permit_number' => ['nullable', 'string', 'max:50'],
            'developer' => ['nullable', 'string', 'max:120'],
            'handover' => ['nullable', 'string', 'max:40'],
            'payment_plan' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in(array_keys(Property::STATUSES))],
            'owner_name' => ['nullable', 'string', 'max:120'],
            'owner_phone' => ['nullable', 'string', 'max:40'],
            'owner_email' => ['nullable', 'email', 'max:190'],
            'owner_notes' => ['nullable', 'string', 'max:5000'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'photos' => ['nullable', 'array', 'max:15'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
            'cover_image' => ['nullable', 'integer'],
        ], [
            'photos.*.max' => 'Each photo must be 5 MB or smaller.',
            'photos.*.image' => 'Photos must be JPG, PNG or WebP images.',
            'photos.max' => 'You can upload up to 15 photos at a time.',
        ]);

        unset($data['photos'], $data['delete_images'], $data['cover_image']);

        return $data;
    }
}
