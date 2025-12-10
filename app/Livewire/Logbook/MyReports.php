<?php

namespace App\Livewire\Logbook;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\DailyReport;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class MyReports extends Component
{
    use WithPagination;

    public function render()
    {
        $reports = DailyReport::with(['shift', 'location'])
            ->where('user_id', Auth::id())
            ->latest('report_date')
            ->paginate(10);

        return view('livewire.logbook.my-reports', compact('reports'));
    }
}