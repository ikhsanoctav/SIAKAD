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
            $table->string('phone', 50)->nullable()->after('email');
            $table->string('gender', 30)->nullable()->after('phone');
            $table->string('religion', 30)->nullable()->after('gender');
            $table->string('birth_place', 100)->nullable()->after('religion');
            $table->date('birth_date')->nullable()->after('birth_place');
            $table->string('faculty', 150)->nullable()->after('birth_date');
            $table->string('department', 150)->nullable()->after('faculty');
            $table->unsignedSmallInteger('entry_year')->nullable()->after('department');
            $table->unsignedTinyInteger('semester')->nullable()->after('entry_year');
            $table->text('address')->nullable()->after('semester');
            $table->string('longitude', 50)->nullable()->after('address');
            $table->string('latitude', 50)->nullable()->after('longitude');
            $table->string('province', 100)->nullable()->after('latitude');
            $table->string('regency', 100)->nullable()->after('province');
            $table->string('district', 100)->nullable()->after('regency');
            $table->string('village', 100)->nullable()->after('district');
            $table->string('father_name', 150)->nullable()->after('village');
            $table->string('mother_name', 150)->nullable()->after('father_name');
            $table->string('father_job', 100)->nullable()->after('mother_name');
            $table->string('mother_job', 100)->nullable()->after('father_job');
            $table->text('parent_address')->nullable()->after('mother_job');
            $table->string('parent_income_father', 100)->nullable()->after('parent_address');
            $table->string('parent_income_mother', 100)->nullable()->after('parent_income_father');
            $table->string('parent_phone', 50)->nullable()->after('parent_income_mother');
            $table->string('school_name', 150)->nullable()->after('parent_phone');
            $table->string('school_phone', 50)->nullable()->after('school_name');
            $table->text('school_address')->nullable()->after('school_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'gender',
                'religion',
                'birth_place',
                'birth_date',
                'faculty',
                'department',
                'entry_year',
                'semester',
                'address',
                'longitude',
                'latitude',
                'province',
                'regency',
                'district',
                'village',
                'father_name',
                'mother_name',
                'father_job',
                'mother_job',
                'parent_address',
                'parent_income_father',
                'parent_income_mother',
                'parent_phone',
                'school_name',
                'school_phone',
                'school_address',
            ]);
        });
    }
};
