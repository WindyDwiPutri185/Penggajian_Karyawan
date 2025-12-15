<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'staff_id',
        'date',
        'check_in',
        'check_out',
        'hours_worked',
        'status',
        'notes'
    ];

    protected $casts = [
        'date' => 'date',           // Cast sebagai date sesuai kolom database
        'check_in' => 'datetime',   // opsional, kalau ingin cast juga
        'check_out' => 'datetime',  // opsional
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }
}
