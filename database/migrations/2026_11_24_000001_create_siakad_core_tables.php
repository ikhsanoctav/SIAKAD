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
        // 1. Faculties & Departments
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->string('degree', 10)->default('S1');
            $table->timestamps();
        });

        // 2. Lecturers (Dosen Pengampu & Dosen Wali)
        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 50)->nullable()->unique();
            $table->string('nidn', 50)->nullable()->unique();
            $table->string('name');
            $table->string('academic_title')->nullable();
            $table->string('email')->unique();
            $table->string('faculty');
            $table->string('department');
            $table->boolean('is_advisor')->default(true); // Dosen Wali Perwalian
            $table->string('phone', 50)->nullable();
            $table->timestamps();
        });

        // 3. Students (Mahasiswa Terdaftar SIAKAD)
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('npm', 50)->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('faculty');
            $table->string('department');
            $table->integer('entry_year')->default(2022);
            $table->integer('semester')->default(6);
            $table->string('status', 30)->default('aktif'); // aktif, cuti, lulus
            $table->foreignId('advisor_id')->nullable()->constrained('lecturers')->nullOnDelete(); // Dosen Wali
            $table->string('phone', 50)->nullable();
            $table->timestamps();
        });

        // 4. Courses (Master Mata Kuliah)
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->integer('credits')->default(3);
            $table->integer('semester')->default(6);
            $table->string('department');
            $table->timestamps();
        });

        // 5. Course Classes (Kelas Perkuliahan Resmi SIAKAD)
        Schema::create('course_classes', function (Blueprint $table) {
            $table->id();
            $table->string('siakad_class_id', 50)->unique(); // e.g. SKD-20252-IF301A
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('class_code', 50); // e.g. IF-22-A
            $table->foreignId('lecturer_id')->constrained('lecturers')->cascadeOnDelete(); // Dosen Pengampu
            $table->string('academic_year', 20)->default('2025/2026');
            $table->string('semester_type', 20)->default('Genap');
            $table->string('schedule_day', 30)->default('Senin');
            $table->string('schedule_time', 50)->default('08:00 - 10:30 WIB');
            $table->string('room', 100)->default('Ruang Kelas');
            $table->integer('quota')->default(40);
            $table->timestamps();
        });

        // 6. Study Plans (KRS / Perwalian Mahasiswa)
        Schema::create('study_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('academic_year', 20)->default('2025/2026');
            $table->string('semester_type', 20)->default('Genap');
            $table->integer('total_credits')->default(0);
            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])->default('approved');
            $table->foreignId('advisor_id')->nullable()->constrained('lecturers')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('advisor_notes')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'academic_year', 'semester_type']);
        });

        // 7. Study Plan Items (Roster Mata Kuliah diambil Mahasiswa pada KRS)
        Schema::create('study_plan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_plan_id')->constrained('study_plans')->cascadeOnDelete();
            $table->foreignId('course_class_id')->constrained('course_classes')->cascadeOnDelete();
            $table->string('siakad_krs_id', 100)->unique(); // e.g. KRS-SKD-20252-IF301A-2210631170001
            $table->enum('status', ['active', 'dropped'])->default('active'); // active (ACC), dropped (Batal-Tambah)
            $table->decimal('final_score', 5, 2)->nullable(); // Nilai dari LMS UKRI
            $table->string('grade_letter', 5)->nullable();   // Nilai huruf (A, B, dll)
            $table->timestamp('lms_synced_at')->nullable();  // Waktu rekap masuk dari LMS
            $table->timestamps();

            $table->unique(['study_plan_id', 'course_class_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_plan_items');
        Schema::dropIfExists('study_plans');
        Schema::dropIfExists('course_classes');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('students');
        Schema::dropIfExists('lecturers');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('faculties');
    }
};
