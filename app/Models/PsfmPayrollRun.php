<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsfmPayrollRun extends Model
{
    protected $table = 'psfm_payroll_runs';

    protected $guarded = [];

    protected $casts = [
        'period_month' => 'date',
        'basic_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(PsfmEmployee::class, 'employee_id');
    }
}
