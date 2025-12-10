<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $guarded = ['id'];

    // Casting agar start_time/end_time otomatis jadi format jam yang enak dibaca
    protected $casts = [
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    public function dailyReports(): HasMany
    {
        return $this->hasMany(DailyReport::class);
    }
}