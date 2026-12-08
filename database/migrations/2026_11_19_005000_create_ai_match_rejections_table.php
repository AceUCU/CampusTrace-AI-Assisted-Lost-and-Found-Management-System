<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_match_rejections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('lost_item_id')
                ->constrained('lost_items')
                ->cascadeOnDelete();

            $table->foreignId('found_item_id')
                ->constrained('found_items')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['user_id', 'lost_item_id', 'found_item_id'],
                'unique_ai_match_rejection'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_match_rejections');
    }
};
