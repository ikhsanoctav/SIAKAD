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
        // 1. Multi-role pivot & security fields on users
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
            if (! Schema::hasColumn('users', 'two_factor_enabled')) {
                $table->boolean('two_factor_enabled')->default(false)->after('is_active');
            }
            if (! Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 50);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['user_id', 'role']);
        });

        // 2. Immutable Audit Logs
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name');
            $table->string('actor_role', 50);
            $table->string('action', 100);
            $table->string('target_type', 100)->nullable();
            $table->string('target_id', 100)->nullable();
            $table->text('reason')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // 3. Academic Periods & Global Academic Rules
        Schema::create('academic_periods', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year', 20);
            $table->string('semester_type', 20);
            $table->boolean('is_active')->default(false);
            $table->boolean('is_krs_open')->default(true);
            $table->boolean('is_krs_revision_open')->default(false);
            $table->boolean('is_grading_open')->default(true);
            $table->integer('max_sks_default')->default(24);
            $table->integer('min_attendance_percent')->default(75);
            $table->date('krs_start_date')->nullable();
            $table->date('krs_end_date')->nullable();
            $table->timestamps();

            $table->unique(['academic_year', 'semester_type']);
        });

        // 4. Asisten Dosen Assignments (Class & Period scoped)
        Schema::create('assistant_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_class_id')->constrained('course_classes')->cascadeOnDelete();
            $table->foreignId('assigned_by_lecturer_id')->nullable()->constrained('lecturers')->nullOnDelete();
            $table->string('academic_year', 20)->default('2025/2026');
            $table->string('semester_type', 20)->default('Genap');
            $table->boolean('can_attendance')->default(true);
            $table->boolean('can_draft_grade')->default(true);
            $table->boolean('can_upload_material')->default(false);
            $table->enum('status', ['active', 'revoked', 'completed'])->default('active');
            $table->json('tasks_checklist')->nullable();
            $table->decimal('logged_hours', 5, 2)->default(0);
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'course_class_id', 'academic_year', 'semester_type'], 'asdos_class_period_unique');
        });

        // 5. Course Prerequisites
        Schema::create('course_prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->foreignId('prerequisite_course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('min_grade', 5)->default('C');
            $table->timestamps();

            $table->unique(['course_id', 'prerequisite_course_id']);
        });

        // 6. Grade Components & Student Grades (Draft Asdos -> Final Dosen -> Lock Akademik)
        Schema::create('grade_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_class_id')->constrained('course_classes')->cascadeOnDelete();
            $table->string('name', 50); // Tugas, Praktikum, UTS, UAS
            $table->integer('weight_percent')->default(25);
            $table->timestamps();
        });

        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_plan_item_id')->unique()->constrained('study_plan_items')->cascadeOnDelete();
            $table->decimal('task_score', 5, 2)->nullable();
            $table->decimal('practicum_score', 5, 2)->nullable();
            $table->decimal('uts_score', 5, 2)->nullable();
            $table->decimal('uas_score', 5, 2)->nullable();
            $table->decimal('final_score', 5, 2)->nullable();
            $table->string('grade_letter', 5)->nullable();
            $table->decimal('grade_point', 3, 2)->nullable();
            $table->boolean('is_draft_by_asdos')->default(false);
            $table->boolean('is_finalized_by_lecturer')->default(false);
            $table->boolean('is_locked_by_akademik')->default(false);
            $table->timestamp('finalized_at')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->timestamps();
        });

        // 7. Keuangan & Dispensasi Tunggakan (WR II -> Keuangan)
        Schema::create('fee_components', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->string('department')->nullable();
            $table->integer('entry_year')->nullable();
            $table->unsignedBigInteger('amount');
            $table->timestamps();
        });

        Schema::create('student_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('fee_component_id')->nullable()->constrained('fee_components')->nullOnDelete();
            $table->string('academic_year', 20)->default('2025/2026');
            $table->string('semester_type', 20)->default('Genap');
            $table->string('invoice_number', 60)->unique();
            $table->string('title');
            $table->unsignedBigInteger('amount');
            $table->unsignedBigInteger('paid_amount')->default(0);
            $table->enum('status', ['unpaid', 'partial', 'paid', 'dispensation'])->default('unpaid');
            $table->date('due_date')->nullable();
            $table->timestamps();
        });

        Schema::create('student_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_bill_id')->constrained('student_bills')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('receipt_number', 60)->unique();
            $table->unsignedBigInteger('amount');
            $table->string('payment_method', 50)->default('Virtual Account');
            $table->string('proof_path')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('verified');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('dispensations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('academic_year', 20)->default('2025/2026');
            $table->string('semester_type', 20)->default('Genap');
            $table->string('dispensation_type', 80)->default('Penundaan & Cicilan Tunggakan');
            $table->text('reason');
            $table->date('agreed_deadline')->nullable();
            $table->text('agreed_terms')->nullable();
            $table->enum('status', [
                'pending_wr2',
                'approved_wr2',
                'rejected_wr2',
                'validated_keuangan',
                'rejected_keuangan',
            ])->default('pending_wr2');
            $table->string('wr2_proof_path')->nullable();
            $table->text('wr2_notes')->nullable();
            $table->foreignId('wr2_approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('wr2_approved_at')->nullable();
            $table->foreignId('keuangan_validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('keuangan_validated_at')->nullable();
            $table->timestamps();
        });

        // 8. Layanan Surat Tata Usaha
        Schema::create('letter_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('letter_type', 100);
            $table->text('purpose');
            $table->string('letter_number', 80)->nullable()->unique();
            $table->string('qr_verification_code', 100)->nullable();
            $table->enum('status', ['submitted', 'verified_tu', 'issued', 'rejected'])->default('submitted');
            $table->text('notes')->nullable();
            $table->foreignId('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });

        // 9. Helpdesk Tickets & Announcements
        Schema::create('helpdesk_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('ticket_number', 40)->unique();
            $table->string('category', 50)->default('Teknis');
            $table->string('subject');
            $table->text('description');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status', ['open', 'in_progress', 'escalated_superadmin', 'resolved'])->default('open');
            $table->string('assigned_to_role', 50)->default('admin_siakad');
            $table->text('resolution_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('target_role', 50)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 10. Soft deletes on core tables
        foreach (['students', 'courses', 'course_classes', 'study_plans'] as $tbl) {
            Schema::table($tbl, function (Blueprint $table) use ($tbl) {
                if (! Schema::hasColumn($tbl, 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['students', 'courses', 'course_classes', 'study_plans'] as $tbl) {
            Schema::table($tbl, function (Blueprint $table) use ($tbl) {
                if (Schema::hasColumn($tbl, 'deleted_at')) {
                    $table->dropSoftDeletes();
                }
            });
        }

        Schema::dropIfExists('announcements');
        Schema::dropIfExists('helpdesk_tickets');
        Schema::dropIfExists('letter_requests');
        Schema::dropIfExists('dispensations');
        Schema::dropIfExists('student_payments');
        Schema::dropIfExists('student_bills');
        Schema::dropIfExists('fee_components');
        Schema::dropIfExists('student_grades');
        Schema::dropIfExists('grade_components');
        Schema::dropIfExists('course_prerequisites');
        Schema::dropIfExists('assistant_assignments');
        Schema::dropIfExists('academic_periods');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('user_roles');

        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(['is_active', 'two_factor_enabled', 'deleted_at'], fn ($c) => Schema::hasColumn('users', $c));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
