<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\SystemSetting;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')]
class Settings extends Component
{
    public $activeTab = 'general';

    // Listener untuk refresh otomatis jika ada event
    protected $listeners = ['refreshComponent' => '$refresh'];

    public function updateSetting($key, $value)
    {
        // Update database
        SystemSetting::where('key', $key)->update(['value' => $value]);
        
        // Kirim notifikasi 'Toast' ke frontend
        $this->dispatch('setting-saved');
    }

    // Helper untuk memilih ikon secara otomatis berdasarkan nama key
    public function getIconForKey($key)
    {
        if (str_contains($key, 'name')) return 'identification';
        if (str_contains($key, 'email')) return 'envelope';
        if (str_contains($key, 'limit') || str_contains($key, 'size')) return 'circle-stack';
        if (str_contains($key, 'date') || str_contains($key, 'time')) return 'clock';
        return 'pencil-square'; // Default icon
    }

    public function render()
    {
        // Ambil data setting dan kelompokkan berdasarkan 'group'
        $groupedSettings = SystemSetting::all()->groupBy('group');

        return view('livewire.admin.settings', [
            'groupedSettings' => $groupedSettings
        ]);
    }
}