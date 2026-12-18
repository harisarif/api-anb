@extends('layouts.admin')

@php($editing = $property->exists)

@section('title', $editing ? 'Edit property' : 'Add property')
@section('heading', $editing ? ($property->status === 'pending' ? 'Review listing request' : 'Edit property') : 'Add property')

@section('actions')
    <a href="{{ route('admin.properties.index') }}" class="btn btn-ghost btn-sm">← All properties</a>
@endsection

@push('styles')
<style>
    .editor-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 22px;
        align-items: start;
    }
    .stack { display: flex; flex-direction: column; gap: 22px; }
    .panel { padding: 24px 24px 8px; }
    .panel h3 {
        font-size: 12px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 16px;
    }
    .side .panel { padding: 20px 20px 6px; }
    .grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
    .grid4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0 16px; }
    .field input[type=number],
    .field input[type=email],
    .field input[type=tel] {
        width: 100%;
        font: inherit;
        color: var(--navy);
        background: var(--white);
        border: 1px solid var(--line);
        border-radius: 6px;
        padding: 11px 13px;
        outline: none;
    }
    .field input[type=number]:focus,
    .field input[type=email]:focus,
    .field input[type=tel]:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,162,103,.22); }
    .title-input { font-size: 20px !important; font-weight: 700; }

    .request-banner {
        background: var(--navy);
        color: var(--white);
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .request-banner p { margin: 4px 0 0; color: rgba(255,255,255,.7); font-size: 14px; }
    .request-banner .acts { display: flex; gap: 10px; }
    .request-banner form { margin: 0; }
    .request-banner .btn-outline-light {
        background: transparent;
        color: var(--gold-light);
        border: 1px solid rgba(201,162,103,.6);
    }

    .photos { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 14px; margin-bottom: 18px; }
    .photo {
        border: 1px solid var(--line);
        border-radius: 8px;
        overflow: hidden;
        background: var(--white);
        font-size: 13px;
    }
    .photo img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block; }
    .photo .opts { padding: 8px 10px; display: flex; flex-direction: column; gap: 4px; }
    .photo label { display: flex; align-items: center; gap: 6px; cursor: pointer; }
    .photo input { accent-color: var(--navy); }
    .photo.is-cover { border-color: var(--gold); box-shadow: 0 0 0 2px rgba(201,162,103,.35); }
    .new-previews { display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); gap: 10px; margin-top: 12px; }
    .new-previews img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; border-radius: 6px; display: block; }

    .check { display: flex; align-items: center; gap: 8px; font-size: 14px; margin-bottom: 18px; cursor: pointer; }
    .check input { accent-color: var(--navy); width: 16px; height: 16px; }

    .contact-links { display: flex; gap: 8px; flex-wrap: wrap; margin: -6px 0 18px; }
    .owner-note {
        background: var(--ivory);
        border-radius: 6px;
        padding: 12px 14px;
        font-size: 14px;
        white-space: pre-line;
        margin-bottom: 18px;
    }
    .save-row { padding-bottom: 16px; }
    .save-row .btn { width: 100%; }

    .error-box {
        background: #FBEDE9;
        color: #8E2F1E;
        border-left: 3px solid #B4442F;
        padding: 11px 14px;
        border-radius: 4px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    @media (max-width: 1100px) {
        .editor-grid { grid-template-columns: 1fr; }
        .grid4 { grid-template-columns: 1fr 1fr; }
    }
</style>
@endpush

@section('content')
    @if ($errors->any())
        <div class="error-box">
            Please fix the highlighted fields and save again.
            @if ($errors->has('photos') || collect($errors->keys())->contains(fn ($k) => str_starts_with($k, 'photos.')))
                <br>{{ $errors->first('photos') ?: $errors->first('photos.*') }}
            @endif
        </div>
    @endif

    @if ($editing && $property->status === 'pending')
        <div class="request-banner">
            <div>
                <strong>Submitted from the website {{ $property->created_at->diffForHumans() }}</strong>
                <p>Check the details and photos, contact the owner, then approve it to show it on the website.</p>
            </div>
            <div class="acts">
                <form method="POST" action="{{ route('admin.properties.approve', $property) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-gold btn-sm">Approve &amp; publish</button>
                </form>
                <form method="POST" action="{{ route('admin.properties.reject', $property) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-outline-light">Reject</button>
                </form>
            </div>
        </div>
    @endif

    <form method="POST"
          action="{{ $editing ? route('admin.properties.update', $property) : route('admin.properties.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="editor-grid">
            {{-- Main column --}}
            <div class="stack">
                <div class="card panel">
                    <h3>Listing</h3>

                    <div class="field">
                        <label for="title">Title</label>
                        <input id="title" type="text" name="title" class="title-input" required maxlength="200"
                               value="{{ old('title', $property->title) }}" placeholder="e.g. 2 bed apartment with sea view in Dubai Marina">
                        @error('title') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid2">
                        <div class="field">
                            <label for="purpose">Purpose</label>
                            <select id="purpose" name="purpose">
                                @foreach (\App\Models\Property::PURPOSES as $key => $label)
                                    <option value="{{ $key }}" @selected(old('purpose', $property->purpose) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="type" id="type-label">Property type</label>
                            <select id="type" name="type">
                                @foreach (\App\Models\Property::TYPES as $key => $label)
                                    <option value="{{ $key }}" @selected(old('type', $property->type) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid2">
                        <div class="field">
                            <label for="location">Area / community</label>
                            <input id="location" type="text" name="location" required maxlength="150"
                                   value="{{ old('location', $property->location) }}" placeholder="e.g. Dubai Marina">
                            @error('location') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="address">Building / address</label>
                            <input id="address" type="text" name="address" maxlength="255"
                                   value="{{ old('address', $property->address) }}" placeholder="Optional">
                        </div>
                    </div>

                    <div class="grid4">
                        <div class="field">
                            <label for="price" id="price-label">Price (AED)</label>
                            <input id="price" type="number" name="price" min="0" step="1"
                                   value="{{ old('price', $property->price) }}">
                            <div class="hint" id="price-hint">Yearly rent for rentals</div>
                            @error('price') <div class="field-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="field">
                            <label for="bedrooms">Bedrooms</label>
                            <select id="bedrooms" name="bedrooms">
                                <option value="">—</option>
                                @foreach (range(0, 10) as $n)
                                    <option value="{{ $n }}" @selected((string) old('bedrooms', $property->bedrooms) === (string) $n)>{{ $n === 0 ? 'Studio' : $n }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="bathrooms">Bathrooms</label>
                            <select id="bathrooms" name="bathrooms">
                                <option value="">—</option>
                                @foreach (range(1, 10) as $n)
                                    <option value="{{ $n }}" @selected((string) old('bathrooms', $property->bathrooms) === (string) $n)>{{ $n }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="area_sqft">Size (sq ft)</label>
                            <input id="area_sqft" type="number" name="area_sqft" min="0" step="1"
                                   value="{{ old('area_sqft', $property->area_sqft) }}">
                        </div>
                    </div>

                    <div class="field">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="8" maxlength="20000"
                                  placeholder="Shown on the website. Views, finishing, parking, nearby metro, service charges...">{{ old('description', $property->description) }}</textarea>
                        @error('description') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="slug">URL slug</label>
                        <input id="slug" type="text" name="slug" maxlength="200"
                               value="{{ old('slug', $property->slug) }}" placeholder="leave blank to make it from the title">
                    </div>
                </div>

                <div class="card panel" id="offplan-box">
                    <h3>Off-plan details</h3>
                    <div class="grid2">
                        <div class="field">
                            <label for="developer">Developer</label>
                            <input id="developer" type="text" name="developer" maxlength="120"
                                   value="{{ old('developer', $property->developer) }}" placeholder="e.g. Emaar">
                        </div>
                        <div class="field">
                            <label for="handover">Handover</label>
                            <input id="handover" type="text" name="handover" maxlength="40"
                                   value="{{ old('handover', $property->handover) }}" placeholder="e.g. Q4 2028">
                        </div>
                    </div>
                    <div class="field">
                        <label for="payment_plan">Payment plan</label>
                        <input id="payment_plan" type="text" name="payment_plan" maxlength="120"
                               value="{{ old('payment_plan', $property->payment_plan) }}" placeholder="e.g. 60/40, or 20% down then 1% monthly">
                        <div class="hint">Off-plan listings show under the Off-plan tab on the website, with the price shown as "From AED ...".</div>
                    </div>
                </div>

                <div class="card panel">
                    <h3>Photos</h3>

                    @if ($editing && $property->images->isNotEmpty())
                        <div class="photos">
                            @foreach ($property->images as $i => $img)
                                <div class="photo {{ $i === 0 ? 'is-cover' : '' }}">
                                    <img src="{{ $img->url() }}" alt="">
                                    <div class="opts">
                                        <label><input type="radio" name="cover_image" value="{{ $img->id }}" @checked($i === 0)> Cover photo</label>
                                        <label><input type="checkbox" name="delete_images[]" value="{{ $img->id }}"> Delete</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="field">
                        <label for="photos">{{ $editing && $property->images->isNotEmpty() ? 'Add more photos' : 'Upload photos' }}</label>
                        <input id="photos" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp">
                        <div class="hint">JPG, PNG or WebP, up to 5 MB each, 15 at a time. The first photo is the cover.</div>
                        <div class="new-previews" id="new-previews"></div>
                    </div>
                </div>
            </div>

            {{-- Side column --}}
            <div class="stack side">
                <div class="card panel">
                    <h3>Publish</h3>

                    <div class="field">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            @foreach (\App\Models\Property::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $property->status) === $key)>
                                    {{ $key === 'published' ? 'Published (live on website)' : $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <label class="check">
                        <input type="checkbox" name="featured" value="1" @checked(old('featured', $property->featured))>
                        Featured (shown first on the website)
                    </label>

                    <div class="field">
                        <label for="permit_number">Advertising permit no.</label>
                        <input id="permit_number" type="text" name="permit_number" maxlength="50"
                               value="{{ old('permit_number', $property->permit_number) }}" placeholder="Optional">
                    </div>

                    <div class="save-row">
                        <button type="submit" class="btn btn-gold">{{ $editing ? 'Save changes' : 'Create property' }}</button>
                    </div>
                </div>

                <div class="card panel">
                    <h3>Owner contact <span style="text-transform:none;letter-spacing:0;font-weight:500">(private)</span></h3>

                    <div class="field">
                        <label for="owner_name">Name</label>
                        <input id="owner_name" type="text" name="owner_name" maxlength="120"
                               value="{{ old('owner_name', $property->owner_name) }}">
                    </div>
                    <div class="field">
                        <label for="owner_phone">Phone</label>
                        <input id="owner_phone" type="tel" name="owner_phone" maxlength="40"
                               value="{{ old('owner_phone', $property->owner_phone) }}">
                    </div>

                    @if ($property->owner_phone)
                        @php($digits = preg_replace('/\D/', '', $property->owner_phone))
                        <div class="contact-links">
                            <a class="btn btn-ghost btn-sm" href="tel:{{ preg_replace('/[^0-9+]/', '', $property->owner_phone) }}">Call</a>
                            <a class="btn btn-ghost btn-sm" href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener">WhatsApp</a>
                            @if ($property->owner_email)
                                <a class="btn btn-ghost btn-sm" href="mailto:{{ $property->owner_email }}">Email</a>
                            @endif
                        </div>
                    @endif

                    <div class="field">
                        <label for="owner_email">Email</label>
                        <input id="owner_email" type="email" name="owner_email" maxlength="190"
                               value="{{ old('owner_email', $property->owner_email) }}">
                        @error('owner_email') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="owner_notes">Owner's message</label>
                        <textarea id="owner_notes" name="owner_notes" rows="4" maxlength="5000">{{ old('owner_notes', $property->owner_notes) }}</textarea>
                    </div>
                </div>

                <div class="card panel">
                    <h3>Internal notes</h3>
                    <div class="field">
                        <textarea name="admin_notes" rows="4" maxlength="5000"
                                  placeholder="Only visible in the admin panel">{{ old('admin_notes', $property->admin_notes) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        // Off-plan: show the "Off-plan details" box and adjust labels.
        (function () {
            var purpose = document.getElementById('purpose');
            var box = document.getElementById('offplan-box');
            var typeLabel = document.getElementById('type-label');
            var priceLabel = document.getElementById('price-label');
            var priceHint = document.getElementById('price-hint');
            function toggle() {
                var v = purpose.value;
                box.style.display = v === 'offplan' ? '' : 'none';
                typeLabel.textContent = v === 'offplan' ? 'Unit type' : 'Property type';
                priceLabel.textContent = v === 'offplan' ? 'Starting price (AED)' : v === 'rent' ? 'Rent / year (AED)' : 'Price (AED)';
                priceHint.textContent = v === 'offplan' ? 'Shown as "From AED ..."' : v === 'rent' ? 'Yearly rent' : '';
            }
            purpose.addEventListener('change', toggle);
            toggle();
        })();

        // Preview newly chosen photos before saving.
        document.getElementById('photos').addEventListener('change', function () {
            var box = document.getElementById('new-previews');
            box.innerHTML = '';
            Array.prototype.forEach.call(this.files || [], function (file) {
                var img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = '';
                box.appendChild(img);
            });
        });
    </script>
@endsection
