<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('verifications', function (Blueprint $table) {
            if (!Schema::hasColumn('verifications', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }

            if (!Schema::hasColumn('verifications', 'lost_item_id')) {
                $table->unsignedBigInteger('lost_item_id')->nullable();
            }

            if (!Schema::hasColumn('verifications', 'found_item_id')) {
                $table->unsignedBigInteger('found_item_id')->nullable();
            }

            if (!Schema::hasColumn('verifications', 'match_confidence')) {
                $table->decimal('match_confidence', 5, 2)->nullable();
            }

            if (!Schema::hasColumn('verifications', 'match_status')) {
                $table->string('match_status')->nullable();
            }
        });

        Schema::table('claims', function (Blueprint $table) {
            if (!Schema::hasColumn('claims', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }

            if (!Schema::hasColumn('claims', 'verification_id')) {
                $table->unsignedBigInteger('verification_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Keep existing data and columns when rolling back.
    }
};
