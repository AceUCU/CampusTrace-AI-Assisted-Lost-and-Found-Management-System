<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('verifications', 'user_id')) {
            Schema::table('verifications', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('verifications', 'user_id')) {
            Schema::table('verifications', function (Blueprint $table) {
                // Remove this only if this migration created the column.
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }
};
