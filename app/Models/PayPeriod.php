<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayPeriod extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pay_periods';

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
    ];

    // Soft delete
    protected $dates = ['deleted_at'];

    // Casting tanggal agar bisa pakai ->format() di Blade
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}
