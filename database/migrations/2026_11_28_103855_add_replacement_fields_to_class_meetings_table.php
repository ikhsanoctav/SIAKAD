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
        Schema::table('class_meetings', function (Blueprint $table) {
            $table->boolean('is_replacement')->default(false)->after('method');
            $table->string('replacement_status', 30)->nullable()->after('is_replacement');
            $table->text('replacement_reason')->nullable()->after('replacement_status');
            $table->date('replacement_date')->nullable()->after('replacement_reason');
            $table->string('replacement_start_time', 10)->nullable()->after('replacement_date');
            $table->string('replacement_end_time', 10)->nullable()->after('replacement_start_time');
            $table->unsignedBigInteger('requested_by')->nullable()->after('replacement_end_time');
            $table->unsignedBigInteger('approved_by')->nullable()->after('requested_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('class_meetings', function (Blueprint $table) {
            $table->dropColumn([
                'is_replacement',
                'replacement_status',
                'replacement_reason',
                'replacement_date',
                'replacement_start_time',
                'replacement_end_time',
                'requested_by',
                'approved_by',
            ]);
        });
    }
};
