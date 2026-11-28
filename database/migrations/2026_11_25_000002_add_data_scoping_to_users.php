<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'scope_level')) {
                $table->string('scope_level', 30)->default('global')->after('two_factor_enabled'); // global, faculty, department
            }
            if (! Schema::hasColumn('users', 'scope_faculty')) {
                $table->string('scope_faculty')->nullable()->after('scope_level');
            }
            if (! Schema::hasColumn('users', 'scope_department')) {
                $table->string('scope_department')->nullable()->after('scope_faculty');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(['scope_level', 'scope_faculty', 'scope_department'], fn ($c) => Schema::hasColumn('users', $c));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
