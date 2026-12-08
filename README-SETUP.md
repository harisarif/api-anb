# ANB admin panel — setup

These files go on top of a fresh Laravel project. They add:
- a login page at `/` (what you see when you open api.anbrealestate.com)
- an admin dashboard at `/dashboard` (navy sidebar, ANB brand colours, Montserrat)
- `php artisan admin:create` to make the admin login
- `deploy/deploy-api.sh` for one-command deploys on the server

No npm build is needed. The styles are inside the Blade files.

## 1. On your PC (Laragon terminal)

```
cd D:\laragon\www
composer create-project laravel/laravel anb-api
```

Unzip this pack and copy its folders into `D:\laragon\www\anb-api`, saying **yes to replace** when asked
(`routes/web.php` and `routes/console.php` get replaced).

Test locally:
```
cd anb-api
php artisan migrate
php artisan admin:create
php artisan serve
```
Open http://127.0.0.1:8000 → login page → sign in → dashboard.

## 2. Push to GitHub

Create an empty **private** repo on GitHub (for example `anb-api`), then:
```
git init
git add .
git commit -m "ANB admin panel"
git branch -M main
git remote add origin https://github.com/USERNAME/anb-api.git
git push -u origin main
```
`.env` and `vendor/` are already in Laravel's `.gitignore`, so they don't get pushed.

## 3. On the server

See the chat for the server commands (deploy key, clone, `.env`, migrate, `admin:create`).
