<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('verifications', 'lost_item_id')) {
            Schema::table('verifications', function (Blueprint $table) {
                $table->unsignedBigInteger('lost_item_id')->nullable();
            });
        }

        if (!Schema::hasColumn('lost_items', 'status')) {
            Schema::table('lost_items', function (Blueprint $table) {
                $table->string('status')->default('Active');
            });
        }

        if (!Schema::hasColumn('found_items', 'status')) {
            Schema::table('found_items', function (Blueprint $table) {
                $table->string('status')->default('Active');
            });
        }
    }

    public function down(): void
    {
        // Intentionally leave existing columns untouched.
        // This avoids accidentally removing columns that existed
        // before this migration was created.
    }
};
