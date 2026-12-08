<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('middle_initial')->nullable()->after('first_name');
            $table->string('last_name')->nullable()->after('middle_initial');
            $table->string('student_id')->nullable()->unique()->after('last_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['student_id']);
            $table->dropColumn([
                'first_name',
                'middle_initial',
                'last_name',
                'student_id',
            ]);
        });
    }
};