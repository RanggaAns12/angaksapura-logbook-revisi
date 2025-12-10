<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kita tambahkan kolom ini SETELAH tabel departments pasti sudah dibuat
            $table->foreignId('department_id')
                  ->nullable()
                  ->after('position') // Letakkan setelah kolom position
                  ->constrained('departments') // Relasi Foreign Key aktif
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
        });
    }
};