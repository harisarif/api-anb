# Blogs for the ANB backend

## What this adds
- Admin: **Blogs** in the sidebar → list, search, filter, create, edit, delete
  - title, URL slug (auto from title), short summary, rich-text post (Trix editor)
  - cover image upload with preview, draft / published / scheduled, SEO title + description
- Dashboard: real blog counts
- Public API for the React site:
  - `GET /api/blogs?page=1&per_page=9&search=...` → published posts (no body)
  - `GET /api/blogs/{slug}` → one published post with its body (HTML)

## Files
New: `app/Models/Blog.php`, `app/Http/Controllers/Admin/BlogController.php`,
`app/Http/Controllers/Api/BlogController.php`, `app/Http/Controllers/DashboardController.php`,
`app/Http/Resources/BlogResource.php`, `routes/api.php`,
`database/migrations/2026_12_14_000000_create_blogs_table.php`,
`resources/views/admin/blogs/index.blade.php`, `resources/views/admin/blogs/form.blade.php`

Changed: `routes/web.php`, `resources/views/layouts/admin.blade.php`,
`resources/views/dashboard.blade.php`, `deploy/deploy-api.sh`

## One manual edit: turn on API routes
Open `bootstrap/app.php` and add the `api:` line inside `withRouting(...)`:

```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```
