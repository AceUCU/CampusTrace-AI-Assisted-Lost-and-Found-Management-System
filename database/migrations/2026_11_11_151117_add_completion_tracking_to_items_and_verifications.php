<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lost_items', function (Blueprint $table) {
            $table->string('status')->default('Active');
        });

        Schema::table('found_items', function (Blueprint $table) {
            $table->string('status')->default('Active');
        });

        Schema::table('verifications', function (Blueprint $table) {
            $table->foreignId('lost_item_id')
                ->nullable()
                ->after('found_item_id')
                ->constrained('lost_items')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('verifications', function (Blueprint $table) {
            $table->dropForeign(['lost_item_id']);
            $table->dropColumn('lost_item_id');
        });

        Schema::table('found_items', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('lost_items', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};