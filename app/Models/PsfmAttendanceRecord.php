<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsfmAttendanceRecord extends Model
{
    protected $table = 'psfm_attendance_records';

    protected $guarded = [];

    protected $casts = [
        'work_date' => 'date',
        'overtime_hours' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(PsfmEmployee::class, 'employee_id');
    }
}
