<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'disabled_by_name')) {
                $table->string('disabled_by_name')->nullable();
            }

            if (!Schema::hasColumn('users', 'disabled_by_email')) {
                $table->string('disabled_by_email')->nullable();
            }

            if (!Schema::hasColumn('users', 'disabled_by_contact_number')) {
                $table->string('disabled_by_contact_number', 20)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'disabled_by_name',
                'disabled_by_email',
                'disabled_by_contact_number',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
