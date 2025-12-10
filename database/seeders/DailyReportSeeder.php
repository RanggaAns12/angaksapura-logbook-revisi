<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DailyReport;
use App\Models\ReportActivity;
use App\Models\User;
use App\Models\Shift;
use App\Models\Location;
use Carbon\Carbon;
use Faker\Factory as Faker;

class DailyReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Gunakan locale Indonesia

        // 1. Ambil ID dari data master yang sudah ada
        $userIds = User::pluck('id')->toArray();
        $shiftIds = Shift::pluck('id')->toArray();
        $locationIds = Location::pluck('id')->toArray();

        // Cek kelengkapan data master
        if (empty($userIds) || empty($shiftIds) || empty($locationIds)) {
            $this->command->error('Error: Pastikan tabel Users, Shifts, dan Locations sudah terisi data!');
            return;
        }

        $year = date('Y'); // Ganti tahun sesuai kebutuhan (misal: 2025)
        $month = 12;  // Desember

        $this->command->info("Memulai generate data laporan untuk {$month}-{$year}...");

        // 2. Loop Tanggal 1 - 31
        for ($day = 1; $day <= 31; $day++) {
            
            // Cek validitas tanggal (misal untuk menghindari tgl 31 di bulan yg cuma 30 hari, meski Des ada 31)
            if (!checkdate($month, $day, $year)) continue;

            $date = Carbon::create($year, $month, $day);

            // 3. Loop 5 Laporan per Hari
            for ($i = 0; $i < 5; $i++) {
                
                // Tentukan status secara acak
                $status = $faker->randomElement(['submitted', 'approved', 'revision_needed']);
                
                // Jika approved, isi data approver
                $approvedBy = ($status === 'approved') ? $faker->randomElement($userIds) : null;
                $approvedAt = ($status === 'approved') ? $date->copy()->setTime(rand(18, 23), rand(0, 59)) : null;

                // Create Laporan Header
                $report = DailyReport::create([
                    'user_id' => $faker->randomElement($userIds),
                    'report_date' => $date->format('Y-m-d'),
                    'shift_id' => $faker->randomElement($shiftIds),
                    'location_id' => $faker->randomElement($locationIds),
                    'handover_notes' => $faker->paragraph(1), // Catatan handover dummy
                    'status' => $status,
                    'approved_by' => $approvedBy,
                    'approved_at' => $approvedAt,
                    // Manipulasi created_at agar terlihat natural sesuai tanggal laporan
                    'created_at' => $date->copy()->setTime(rand(7, 20), rand(0, 59)),
                    'updated_at' => $date->copy()->setTime(rand(20, 23), rand(0, 59)),
                ]);

                // 4. Create Aktivitas untuk setiap laporan (3-5 aktivitas random)
                $numActivities = rand(3, 5);
                for ($j = 0; $j < $numActivities; $j++) {
                    ReportActivity::create([
                        'daily_report_id' => $report->id,
                        'time' => $faker->time('H:i'), // Jam random
                        'activity' => $faker->sentence(rand(5, 10)), // Deskripsi aktivitas dummy
                        'condition_status' => $faker->randomElement(['Normal', 'Normal', 'Normal', 'Rusak', 'Perlu Perhatian']), // Weighted random
                        'created_at' => $report->created_at,
                        'updated_at' => $report->updated_at,
                    ]);
                }
            }
        }

        $this->command->info('Berhasil! Data dummy laporan 1-31 Desember telah dibuat.');
    }
}