<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_attachments', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel aktivitas, bukan report utama (agar spesifik per kegiatan)
            $table->foreignId('report_activity_id')->constrained('report_activities')->cascadeOnDelete();
            $table->string('file_path'); // Lokasi file di storage
            $table->string('file_type')->nullable(); // jpg, png, dll
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_attachments');
    }
};