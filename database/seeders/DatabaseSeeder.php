<?php

namespace Database\Seeders;

// 1. INI YANG PENTING (Sering lupa di-import)
use Illuminate\Database\Seeder; 

// Import Model yang digunakan
use App\Models\User;
use App\Models\Department;
use App\Models\Shift;
use App\Models\Location;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // A. Buat Master Data Departemen
        $deptOps = Department::create(['name' => 'Operasional', 'code' => 'OPS']);
        $deptTech = Department::create(['name' => 'Teknik & Maintenance', 'code' => 'TECH']);

        // B. Buat Master Data Shift
        Shift::insert([
            ['name' => 'Shift Pagi', 'start_time' => '06:00:00', 'end_time' => '14:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Shift Siang', 'start_time' => '14:00:00', 'end_time' => '22:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Shift Malam', 'start_time' => '22:00:00', 'end_time' => '06:00:00', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // C. Buat Master Data Lokasi
        Location::insert([
            ['name' => 'Terminal 3 - Gate 1', 'area_code' => 'T3-G1', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Terminal 3 - Ruang Server', 'area_code' => 'T3-SVR', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gudang Kargo A', 'area_code' => 'CRG-A', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // D. Buat User ADMIN
        User::create([
            'nip' => 'ADM001',
            'name' => 'Super Admin',
            'email' => 'admin@angkasapura.com',
            'role' => 'admin',
            'position' => 'Kepala Operasional',
            'password' => Hash::make('password'),
            'department_id' => $deptOps->id,
            'is_active' => true,
        ]);

        // E. Buat User STAFF
        User::create([
            'nip' => 'STF001',
            'name' => 'Budi Teknisi',
            'email' => 'staff@angkasapura.com',
            'role' => 'staff',
            'position' => 'Staff Lapangan',
            'password' => Hash::make('password'),
            'department_id' => $deptTech->id,
            'is_active' => true,
        ]);
    }
}
