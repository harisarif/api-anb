<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            // Listing details (shown on the website once published)
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('purpose', 10);              // sale | rent
            $table->string('type', 30);                 // apartment, villa, ...
            $table->string('location', 150);            // community / area, e.g. Dubai Marina
            $table->string('address')->nullable();
            $table->unsignedBigInteger('price')->nullable(); // AED; yearly for rent
            $table->unsignedTinyInteger('bedrooms')->nullable(); // 0 = studio
            $table->unsignedTinyInteger('bathrooms')->nullable();
            $table->unsignedInteger('area_sqft')->nullable();
            $table->text('description')->nullable();
            $table->string('permit_number', 50)->nullable(); // advertising permit
            $table->boolean('featured')->default(false);

            // Workflow
            $table->string('status', 20)->default('pending'); // pending | published | draft | rejected
            $table->string('source', 20)->default('admin');   // admin | website
            $table->timestamp('published_at')->nullable();

            // Owner contact (private: never sent by the public API)
            $table->string('owner_name', 120)->nullable();
            $table->string('owner_phone', 40)->nullable();
            $table->string('owner_email', 190)->nullable();
            $table->text('owner_notes')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['purpose', 'type']);
        });

        Schema::create('property_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_images');
        Schema::dropIfExists('properties');
    }
};
