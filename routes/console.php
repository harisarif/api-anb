<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Usage: php artisan admin:create
Artisan::command('admin:create', function () {
    $name = $this->ask('Name', 'Admin');
    $email = $this->ask('Email');
    $password = $this->secret('Password (min 8 characters)');

    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 8) {
        $this->error('Enter a valid email and a password of at least 8 characters.');

        return 1;
    }

    // The User model hashes the password automatically.
    User::updateOrCreate(
        ['email' => $email],
        ['name' => $name, 'password' => $password],
    );

    $this->info("Admin login ready: {$email}");

    return 0;
})->purpose('Create an admin login, or reset its password');
