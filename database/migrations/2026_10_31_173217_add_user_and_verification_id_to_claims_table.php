<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('claims', 'user_id')) {
            Schema::table('claims', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('claims', 'verification_id')) {
            Schema::table('claims', function (Blueprint $table) {
                $table->foreignId('verification_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('verifications')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        // No automatic rollback to avoid removing existing columns.
    }
};