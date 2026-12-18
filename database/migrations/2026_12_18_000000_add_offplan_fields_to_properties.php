<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Off-plan project details (only used when type = offplan)
            $table->string('developer', 120)->nullable()->after('permit_number');   // e.g. Emaar
            $table->string('handover', 40)->nullable()->after('developer');         // e.g. Q4 2028
            $table->string('payment_plan', 120)->nullable()->after('handover');     // e.g. 60/40, 1% monthly
        });

        // "Off-plan" used to be a property type; it's now a purpose (Off-plan / For sale / For rent).
        DB::table('properties')->where('type', 'offplan')->update(['purpose' => 'offplan', 'type' => 'other']);
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['developer', 'handover', 'payment_plan']);
        });
    }
};
