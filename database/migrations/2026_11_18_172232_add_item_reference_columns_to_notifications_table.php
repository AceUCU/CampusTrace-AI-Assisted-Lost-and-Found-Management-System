<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('notifications', 'lost_item_id')) {
                $table->unsignedBigInteger('lost_item_id')->nullable();
            }

            if (!Schema::hasColumn('notifications', 'found_item_id')) {
                $table->unsignedBigInteger('found_item_id')->nullable();
            }

            if (!Schema::hasColumn('notifications', 'verification_id')) {
                $table->unsignedBigInteger('verification_id')->nullable();
            }

            if (!Schema::hasColumn('notifications', 'claim_schedule_id')) {
                $table->unsignedBigInteger('claim_schedule_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $columns = [
                'lost_item_id',
                'found_item_id',
                'verification_id',
                'claim_schedule_id',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('notifications', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};