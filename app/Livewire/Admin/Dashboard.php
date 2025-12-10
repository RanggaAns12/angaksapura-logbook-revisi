<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\DailyReport;
use App\Models\User;
use App\Models\Location;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.admin')] 
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'total_reports' => DailyReport::whereDate('report_date', today())->count(),
            'pending_review' => DailyReport::where('status', 'submitted')->count(),
            'active_staff' => User::where('role', 'staff')->where('is_active', true)->count(),
            'total_locations' => Location::count(),
            'latest_reports' => DailyReport::with(['user', 'shift', 'location'])
                                ->latest()
                                ->take(5)
                                ->get()
        ]);
    }
}