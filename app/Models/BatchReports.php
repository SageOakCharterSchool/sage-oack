<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchReports extends Model
{
    use HasFactory;

    protected $table = "batch_reports";
    protected $fillable = [
        'cycle_id',
        'section_id',
        'student_id',
        'report_id',
        'created_by',
        'status', // 1 = in queue / 2 = in process / 3 = completed
        'started_at',
        'completed_at',
        'result',
        'payload',
        'job_type', // 1 = Excel reports / 2 = Consolidated / 3 = File Uploads
    ];
}
