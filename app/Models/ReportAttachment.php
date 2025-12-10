<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportAttachment extends Model
{
    protected $guarded = ['id'];

    public function activity(): BelongsTo
    {
        return $this->belongsTo(ReportActivity::class, 'report_activity_id');
    }
    
    // Helper untuk mengambil URL file lengkap
    public function getFileUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }
}