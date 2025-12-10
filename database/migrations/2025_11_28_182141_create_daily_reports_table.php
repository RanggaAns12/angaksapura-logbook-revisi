<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('daily_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('report_date');
            $table->foreignId('shift_id')->constrained('shifts');
            $table->foreignId('location_id')->constrained('locations');
            
            // PERBAIKAN 1: Tambahkan 'approved' dan 'revision_needed' ke dalam ENUM
            $table->enum('status', ['draft', 'submitted', 'approved', 'revision_needed'])->default('draft');
            
            $table->text('handover_notes')->nullable();
            
            // PERBAIKAN 2: Tambahkan kolom untuk data approval
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });

        Schema::create('report_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_report_id')->constrained('daily_reports')->cascadeOnDelete();
            $table->time('time');
            $table->string('activity');
            $table->string('condition_status')->default('Normal'); // Normal, Rusak, Insiden
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_activities');
        Schema::dropIfExists('daily_reports');
    }
};