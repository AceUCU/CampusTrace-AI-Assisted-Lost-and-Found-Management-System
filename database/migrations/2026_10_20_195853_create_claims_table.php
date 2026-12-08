<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->string('confirmation_code')->unique();
            $table->unsignedBigInteger('item_id');
            $table->string('item_name');
            $table->string('meeting_point');
            $table->dateTime('schedule');
            $table->string('claim_status')->default('Scheduled');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};