<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $blogs = Blog::query()
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when(in_array($status, [Blog::DRAFT, Blog::PUBLISHED], true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.blogs.index', compact('blogs', 'search', 'status'));
    }

    public function create()
    {
        return view('admin.blogs.form', ['blog' => new Blog(['status' => Blog::DRAFT])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title']);
        $data['published_at'] = $this->publishDate($data);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('blogs', 'public');
        }

        Blog::create($data);

        return redirect()->route('admin.blogs.index')->with('status', 'Blog post created.');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->validated($request, $blog);

        $data['slug'] = $this->uniqueSlug(($data['slug'] ?? null) ?: $data['title'], $blog->id);
        $data['published_at'] = $this->publishDate($data, $blog);

        if ($request->hasFile('cover_image')) {
            $this->deleteCover($blog);
            $data['cover_image'] = $request->file('cover_image')->store('blogs', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteCover($blog);
            $data['cover_image'] = null;
        }

        $blog->update($data);

        return redirect()->route('admin.blogs.index')->with('status', 'Blog post updated.');
    }

    public function destroy(Blog $blog)
    {
        $this->deleteCover($blog);
        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('status', 'Blog post deleted.');
    }

    private function validated(Request $request, ?Blog $blog = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:'.Blog::DRAFT.','.Blog::PUBLISHED],
            'published_at' => ['nullable', 'date'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'meta_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ], [
            'body.required' => 'Write something in the post before saving.',
            'cover_image.max' => 'The cover image must be 5 MB or smaller.',
        ]);

        unset($data['cover_image']); // handled separately

        return $data;
    }

    /** A published post with no date goes live now; drafts keep whatever date was entered. */
    private function publishDate(array $data, ?Blog $blog = null)
    {
        if (! empty($data['published_at'])) {
            return $data['published_at'];
        }

        if ($data['status'] === Blog::PUBLISHED) {
            return $blog?->published_at ?? now();
        }

        return null;
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'post';
        $slug = $base;
        $i = 2;

        while (Blog::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    private function deleteCover(Blog $blog): void
    {
        if ($blog->cover_image) {
            Storage::disk('public')->delete($blog->cover_image);
        }
    }
}
