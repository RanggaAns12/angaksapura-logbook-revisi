<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // GROUP: GENERAL
            ['key' => 'app_name', 'value' => 'Angsapura Logbook', 'label' => 'Nama Aplikasi', 'type' => 'text', 'group' => 'general'],
            ['key' => 'company_name', 'value' => 'PT Angsapura Indonesia', 'label' => 'Nama Perusahaan', 'type' => 'text', 'group' => 'general'],
            
            // GROUP: OPERATIONAL
            ['key' => 'allow_late_input', 'value' => '1', 'label' => 'Izinkan Input Telat (Backdate)', 'type' => 'boolean', 'group' => 'operational'],
            ['key' => 'max_upload_size', 'value' => '5', 'label' => 'Maks. Ukuran File (MB)', 'type' => 'number', 'group' => 'operational'],
            
            // GROUP: SYSTEM
            ['key' => 'maintenance_mode', 'value' => '0', 'label' => 'Mode Maintenance', 'type' => 'boolean', 'group' => 'system'],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}