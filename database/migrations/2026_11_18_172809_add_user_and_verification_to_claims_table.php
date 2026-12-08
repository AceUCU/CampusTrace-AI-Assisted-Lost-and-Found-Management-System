<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
        Schema::table('claims', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('claims', 'user_id')) {
                $columns[] = 'user_id';
            }

            if (Schema::hasColumn('claims', 'verification_id')) {
                $columns[] = 'verification_id';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};