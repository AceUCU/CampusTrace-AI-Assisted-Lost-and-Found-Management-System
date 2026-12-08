<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claim_schedule_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('claim_id')
                ->constrained('claims')
                ->cascadeOnDelete();

            $table->dateTime('schedule');

            $table->string('status')->default('Scheduled');

            $table->unsignedInteger('attempt_number')->default(1);

            $table->timestamps();

            $table->index(['claim_id', 'attempt_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claim_schedule_histories');
    }
};
