<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PsfmErpClient extends Model
{
    protected $table = 'psfm_erp_clients';

    protected $guarded = [];

    protected $casts = [
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'contract_value' => 'decimal:2',
    ];
}
