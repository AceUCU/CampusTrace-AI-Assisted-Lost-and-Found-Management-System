<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('verifications', function (Blueprint $table) {
            $table->decimal('match_confidence', 5, 2)
                ->nullable()
                ->after('status');

            $table->string('match_status')
                ->nullable()
                ->after('match_confidence');
        });
    }

    public function down(): void
    {
        Schema::table('verifications', function (Blueprint $table) {
            $table->dropColumn([
                'match_confidence',
                'match_status',
            ]);
        });
    }
};