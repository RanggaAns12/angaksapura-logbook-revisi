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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // 1. Identitas Pegawai (Penting untuk Angsapura)
            $table->string('nip')->unique()->comment('Nomor Induk Pegawai'); 
            $table->string('name');
            
            // 2. Autentikasi
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // 3. Hak Akses (Role)
            // Enum membatasi input hanya 'admin' atau 'staff'
            $table->enum('role', ['admin', 'staff'])->default('staff');
            
            // 4. Detail Pekerjaan
            $table->string('position')->nullable()->comment('Jabatan: Teknisi, SPV, Manager');
            
            // Relasi ke tabel Departments
            // Catatan: Pastikan tabel 'departments' dibuat SEBELUM tabel 'users'
            // Jika ragu, hapus 'constrained()' dan biarkan foreignId saja.
            //$table->foreignId('department_id')
                  //->nullable()
                  //->index(); 
            
            // 5. Status & Profil
            $table->boolean('is_active')->default(true)->comment('Jika false, user tidak bisa login');
            $table->string('avatar')->nullable()->comment('Path foto profil');
            
            // 6. Standar Laravel
            $table->rememberToken();
            $table->timestamps();
        });

        // Tabel untuk Reset Password (Bawaan Laravel, biarkan saja satu file)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Tabel untuk Sessions (Bawaan Laravel)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};