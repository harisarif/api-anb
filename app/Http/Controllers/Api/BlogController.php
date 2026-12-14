<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * GET /api/blogs?page=1&per_page=9&search=dubai
     * Published posts, newest first. The list leaves out the full body to stay light.
     */
    public function index(Request $request)
    {
        $perPage = min(max((int) $request->query('per_page', 9), 1), 50);
        $search = trim((string) $request->query('search', ''));

        $blogs = Blog::published()
            ->select(['id', 'title', 'slug', 'excerpt', 'cover_image', 'published_at', 'meta_title', 'meta_description'])
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->orderByDesc('published_at')
            ->paginate($perPage)
            ->withQueryString();

        return BlogResource::collection($blogs);
    }

    /** GET /api/blogs/{slug} — one published post with its full body. */
    public function show(string $slug)
    {
        $blog = Blog::published()->where('slug', $slug)->firstOrFail();

        return new BlogResource($blog);
    }
}
