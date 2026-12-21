<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Support\PropertyPhotos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class PropertySubmissionController extends Controller
{
    /**
     * POST /api/property-submissions  (multipart/form-data)
     * The website's "List your property" form. Saves the listing as "pending"
     * so it only goes live after an admin approves it.
     */
    public function store(Request $request)
    {
        $thanks = "Thanks! We've received your property details and will contact you shortly.";

        // Hidden "website" field: real people leave it empty, spam bots fill it in.
        if (filled($request->input('website'))) {
            return response()->json(['message' => $thanks], 201);
        }

        $max = (int) config('anb.max_owner_photos', 10);

        $data = $request->validate([
            'owner_name' => ['required', 'string', 'max:120'],
            'owner_phone' => ['nullable', 'required_without:owner_email', 'string', 'max:40', 'regex:/^[0-9+()\-\s]{6,40}$/'],
            'owner_email' => ['nullable', 'required_without:owner_phone', 'email', 'max:190'],
            'purpose' => ['required', Rule::in(array_keys(Property::PURPOSES))],
            'type' => ['required', Rule::in([...array_keys(Property::TYPES), 'offplan'])], // 'offplan' = older website form
            'location' => ['required', 'string', 'max:150'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'area_sqft' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'price' => ['nullable', 'integer', 'min:0', 'max:99999999999'],
            'message' => ['nullable', 'string', 'max:5000'],     // private, for the admin
            'description' => ['nullable', 'string', 'max:5000'], // the owner's own words, shown on the site once approved
            'photos' => ['nullable', 'array', "max:{$max}"],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'owner_phone.regex' => 'Please enter a valid phone number.',
            'owner_phone.required_without' => 'Add a phone number or email so we can reach you.',
            'owner_email.required_without' => 'Add a phone number or email so we can reach you.',
            'photos.max' => "You can attach up to {$max} photos.",
            'photos.*.max' => 'Each photo must be 5 MB or smaller.',
            'photos.*.image' => 'Photos must be JPG, PNG or WebP images.',
        ]);

        // Older website form sent off-plan as a type; newer one sends it as the purpose.
        if ($data['type'] === 'offplan') {
            $data['purpose'] = 'offplan';
            $data['type'] = 'other';
        }

        $title = Property::makeTitle($data);

        $property = Property::create([
            'title' => $title,
            'slug' => Property::uniqueSlug($title),
            'purpose' => $data['purpose'],
            'type' => $data['type'],
            'location' => $data['location'],
            'bedrooms' => $data['bedrooms'] ?? null,
            'bathrooms' => $data['bathrooms'] ?? null,
            'area_sqft' => $data['area_sqft'] ?? null,
            'price' => $data['price'] ?? null,
            'owner_name' => $data['owner_name'],
            'owner_phone' => $data['owner_phone'] ?? null,
            'owner_email' => $data['owner_email'] ?? null,
            'owner_notes' => $data['message'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => 'pending',
            'source' => 'website',
        ]);

        PropertyPhotos::add($property, $request->file('photos', []));

        $this->notifyAdmin($property);
        $this->confirmToOwner($property);

        return response()->json([
            'message' => $thanks,
            'reference' => $this->reference($property),
        ], 201);
    }

    private function reference(Property $property): string
    {
        return 'ANB-'.str_pad((string) $property->id, 5, '0', STR_PAD_LEFT);
    }

    /** Plain confirmation email to the owner, only if they gave an email address. */
    private function confirmToOwner(Property $property): void
    {
        if (! $property->owner_email) {
            return;
        }

        $firstName = trim(explode(' ', (string) $property->owner_name)[0]) ?: 'there';
        $reference = $this->reference($property);

        $next = match ($property->purpose) {
            'offplan' => 'One of our agents will call you to talk through your off-plan unit, the payment plan and resale options.',
            'rent' => 'One of our agents will call you to arrange a valuation and talk through the rental.',
            default => 'One of our agents will call you to arrange a valuation.',
        };

        $photos = $property->images()->count();

        $summary = array_filter([
            'Listing: '.$property->title,
            'Purpose: '.$property->purposeLabel(),
            'Area: '.$property->location,
            $property->bedroomsLabel() ? 'Bedrooms: '.$property->bedroomsLabel() : null,
            $property->area_sqft ? 'Size: '.number_format($property->area_sqft).' sq ft' : null,
            $property->priceLabel() ? 'Price: '.$property->priceLabel() : null,
            $photos ? 'Photos: '.$photos : null,
        ]);

        $lines = [
            "Hi {$firstName},",
            '',
            "Thank you for listing your property with ANB Real Estate. We've received your details.",
            $next,
            '',
            'Your reference: '.$reference,
            '',
            'What you sent us:',
            ...$summary,
            '',
            'If anything needs changing, just reply to this email and mention your reference.',
            '',
            'Kind regards,',
            'ANB Real Estate',
        ];

        try {
            Mail::raw(implode("\n", $lines), function ($m) use ($property, $reference) {
                $m->to($property->owner_email, $property->owner_name)
                    ->subject("We've received your property details ({$reference})");

                // Replies from the owner go to the team inbox.
                if ($replyTo = config('anb.notify_email')) {
                    $m->replyTo($replyTo, 'ANB Real Estate');
                }
            });
        } catch (\Throwable $e) {
            report($e); // the submission is already saved; don't fail it over email
        }
    }

    private function notifyAdmin(Property $property): void
    {
        $to = config('anb.notify_email');

        if (! $to) {
            return;
        }

        $lines = [
            'A new property was submitted on the website.',
            '',
            'Listing: '.$property->title,
            'Purpose: '.$property->purposeLabel(),
            'Price: '.($property->priceLabel() ?? 'not given'),
            '',
            'Owner: '.$property->owner_name,
            'Phone: '.($property->owner_phone ?: 'not given'),
            'Email: '.($property->owner_email ?: 'not given'),
            '',
            'Reference: '.$this->reference($property),
            'You can find it in the admin panel under Properties > Requests.',
        ];

        try {
            Mail::raw(implode("\n", $lines), function ($m) use ($to, $property) {
                $m->to($to)->subject('New listing request: '.$property->title);
            });
        } catch (\Throwable $e) {
            report($e); // the owner's submission is already saved; don't fail it over email
        }
    }
}