@extends('layouts.admin')

@php($editing = $blog->exists)

@section('title', $editing ? 'Edit post' : 'New post')
@section('heading', $editing ? 'Edit post' : 'New post')

@section('actions')
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-ghost btn-sm">← All posts</a>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.21/dist/trix.css">
<style>
    .editor-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 22px;
        align-items: start;
    }
    .panel { padding: 24px 24px 8px; }
    .side { display: flex; flex-direction: column; gap: 18px; position: sticky; top: 24px; }
    .side h3 {
        font-size: 12px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 16px;
    }
    .side .panel { padding: 20px 20px 4px; }

    .title-input {
        font-size: 22px !important;
        font-weight: 700;
        padding: 13px 14px !important;
    }

    /* Trix editor in brand colours */
    trix-toolbar { margin-bottom: 8px; }
    trix-toolbar .trix-button-group { border-color: var(--line); border-radius: 6px; }
    trix-toolbar .trix-button { border-color: var(--line); }
    trix-toolbar .trix-button.trix-active { background: rgba(201,162,103,.28); }
    trix-toolbar [data-trix-button-group="file-tools"] { display: none; }
    trix-editor {
        min-height: 360px;
        background: var(--white);
        border: 1px solid var(--line) !important;
        border-radius: 6px;
        padding: 16px 18px !important;
        line-height: 1.7;
    }
    trix-editor:focus { border-color: var(--gold) !important; outline: none; box-shadow: 0 0 0 3px rgba(201,162,103,.22); }
    trix-editor h1 { font-size: 22px; margin: 18px 0 8px; }
    trix-editor a { color: #7A5A28; }

    .cover-preview {
        width: 100%;
        aspect-ratio: 16 / 9;
        border-radius: 8px;
        background: var(--ivory);
        border: 1px dashed var(--line);
        object-fit: cover;
        display: block;
        margin-bottom: 12px;
    }
    .check { display: flex; align-items: center; gap: 8px; font-size: 14px; margin-top: 10px; }
    .check input { accent-color: var(--navy); }
    .save-row { display: flex; gap: 10px; padding-bottom: 18px; }
    .save-row .btn { flex: 1; }

    .error-box {
        background: #FBEDE9;
        color: #8E2F1E;
        border-left: 3px solid #B4442F;
        padding: 11px 14px;
        border-radius: 4px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    @media (max-width: 1080px) {
        .editor-grid { grid-template-columns: 1fr; }
        .side { position: static; }
    }
</style>
@endpush

@section('content')
    @if ($errors->any())
        <div class="error-box">Please fix the highlighted fields and save again.</div>
    @endif

    <form method="POST"
          action="{{ $editing ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="editor-grid">
            {{-- Main column --}}
            <div class="card panel">
                <div class="field">
                    <label for="title">Title</label>
                    <input id="title" type="text" name="title" class="title-input"
                           value="{{ old('title', $blog->title) }}" required maxlength="200">
                    @error('title') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="slug">URL slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $blog->slug) }}" maxlength="200"
                           placeholder="leave blank to make it from the title">
                    <div class="hint">Used in the post's web address, e.g. /blog/<strong>buying-in-dubai-marina</strong></div>
                    @error('slug') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="excerpt">Short summary</label>
                    <textarea id="excerpt" name="excerpt" rows="3" maxlength="500"
                              placeholder="One or two sentences shown on the blog list">{{ old('excerpt', $blog->excerpt) }}</textarea>
                    @error('excerpt') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="body">Post</label>
                    <input id="body" type="hidden" name="body" value="{{ old('body', $blog->body) }}">
                    <trix-editor input="body"></trix-editor>
                    @error('body') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Side column --}}
            <div class="side">
                <div class="card panel">
                    <h3>Publish</h3>

                    <div class="field">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="draft" @selected(old('status', $blog->status) === 'draft')>Draft (hidden)</option>
                            <option value="published" @selected(old('status', $blog->status) === 'published')>Published</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="published_at">Publish date</label>
                        <input id="published_at" type="datetime-local" name="published_at"
                               value="{{ old('published_at', $blog->published_at?->format('Y-m-d\TH:i')) }}">
                        <div class="hint">Leave empty to publish right away. A future date schedules the post.</div>
                        @error('published_at') <div class="field-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="save-row">
                        <button type="submit" class="btn btn-gold">{{ $editing ? 'Save changes' : 'Create post' }}</button>
                    </div>
                </div>

                <div class="card panel">
                    <h3>Cover image</h3>

                    @if ($blog->cover_image)
                        <img id="cover-preview" class="cover-preview" src="{{ $blog->coverUrl() }}" alt="">
                    @else
                        <img id="cover-preview" class="cover-preview" alt="" style="visibility:hidden">
                    @endif

                    <div class="field">
                        <input id="cover_image" type="file" name="cover_image" accept="image/jpeg,image/png,image/webp">
                        <div class="hint">JPG, PNG or WebP, up to 5 MB. Wide images (16:9) look best.</div>
                        @error('cover_image') <div class="field-error">{{ $message }}</div> @enderror

                        @if ($blog->cover_image)
                            <label class="check"><input type="checkbox" name="remove_cover" value="1"> Remove current image</label>
                        @endif
                    </div>
                </div>

                <div class="card panel">
                    <h3>Search engines</h3>

                    <div class="field">
                        <label for="meta_title">Meta title</label>
                        <input id="meta_title" type="text" name="meta_title" maxlength="200"
                               value="{{ old('meta_title', $blog->meta_title) }}" placeholder="Defaults to the post title">
                    </div>

                    <div class="field">
                        <label for="meta_description">Meta description</label>
                        <textarea id="meta_description" name="meta_description" rows="3" maxlength="300"
                                  placeholder="Defaults to the short summary">{{ old('meta_description', $blog->meta_description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/trix@2.1.21/dist/trix.umd.min.js"></script>
    <script>
        // No file uploads inside the post body; the cover image is uploaded separately.
        document.addEventListener('trix-file-accept', function (e) { e.preventDefault(); });

        // Show the chosen cover image before saving.
        document.getElementById('cover_image').addEventListener('change', function () {
            var file = this.files && this.files[0];
            var img = document.getElementById('cover-preview');
            if (!file) return;
            img.src = URL.createObjectURL(file);
            img.style.visibility = 'visible';
        });
    </script>
@endsection
