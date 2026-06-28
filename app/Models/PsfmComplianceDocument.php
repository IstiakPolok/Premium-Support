<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsfmComplianceDocument extends Model
{
    protected $table = 'psfm_compliance_documents';

    protected $guarded = [];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
    ];
}
