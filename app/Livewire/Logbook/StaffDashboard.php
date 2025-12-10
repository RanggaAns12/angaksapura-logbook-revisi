<?php

namespace App\Livewire\Logbook;

use Livewire\Component;
use App\Models\DailyReport;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class StaffDashboard extends Component
{
    public function render()
    {
        $userId = Auth::id();
        
        return view('livewire.logbook.staff-dashboard', [
            'todayReport' => DailyReport::where('user_id', $userId)->whereDate('report_date', today())->first(),
            'totalReports' => DailyReport::where('user_id', $userId)->count(),
            'pendingReports' => DailyReport::where('user_id', $userId)->where('status', 'submitted')->count(),
            'recentReports' => DailyReport::where('user_id', $userId)->latest()->take(3)->get()
        ]);
    }
}