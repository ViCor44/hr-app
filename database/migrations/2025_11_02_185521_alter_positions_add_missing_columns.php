<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            if (!Schema::hasColumn('positions', 'name')) {
                $table->string('name')->after('id');
            }
            if (!Schema::hasColumn('positions', 'code')) {
                $table->string('code')->nullable()->after('name');
            }
            if (!Schema::hasColumn('positions', 'description')) {
                $table->text('description')->nullable()->after('code');
            }
            if (!Schema::hasColumn('positions', 'department_id')) {
                $table->foreignId('department_id')
                      ->nullable()
                      ->constrained('departments')
                      ->nullOnDelete()
                      ->after('description');
            }
            if (!Schema::hasColumn('positions', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            if (Schema::hasColumn('positions', 'department_id')) {
                $table->dropConstrainedForeignId('department_id');
            }
            if (Schema::hasColumn('positions', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('positions', 'code')) {
                $table->dropColumn('code');
            }
            if (Schema::hasColumn('positions', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('positions', 'created_at')) {
                $table->dropTimestamps();
            }
        });
    }
};
