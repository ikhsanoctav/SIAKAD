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
        Schema::create('class_meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_class_id')->constrained('course_classes')->cascadeOnDelete();
            $table->integer('meeting_number'); // Pertemuan 1 - 16
            $table->date('meeting_date');
            $table->string('start_time', 20)->nullable();
            $table->string('end_time', 20)->nullable();
            $table->string('topic')->default('Materi Perkuliahan');
            $table->string('qr_code_token', 100)->nullable()->unique();
            $table->boolean('is_qr_active')->default(false);
            $table->timestamp('qr_expires_at')->nullable();
            $table->string('method', 30)->default('hybrid'); // qr, manual, hybrid
            $table->timestamps();

            $table->unique(['course_class_id', 'meeting_number']);
        });

        Schema::create('class_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_meeting_id')->constrained('class_meetings')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpa'])->default('hadir');
            $table->string('method', 30)->default('manual_dropdown'); // qr_scan, manual_dropdown
            $table->string('notes')->nullable();
            $table->timestamp('scanned_at')->nullable();
            $table->timestamps();

            $table->unique(['class_meeting_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_attendances');
        Schema::dropIfExists('class_meetings');
    }
};
