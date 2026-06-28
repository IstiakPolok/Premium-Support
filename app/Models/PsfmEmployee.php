<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsfmEmployee extends Model
{
    protected $table = 'psfm_employees';

    protected $guarded = [];

    protected $casts = [
        'salary' => 'decimal:2',
        'leave_balance' => 'decimal:2',
        'joining_date' => 'date',
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
    ];

    public function payrollRuns()
    {
        return $this->hasMany(PsfmPayrollRun::class, 'employee_id');
    }

    public function attendanceRecords()
    {
        return $this->hasMany(PsfmAttendanceRecord::class, 'employee_id');
    }
}
