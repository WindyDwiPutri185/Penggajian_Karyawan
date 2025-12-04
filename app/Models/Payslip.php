<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payslip extends Model
{
    use SoftDeletes;

    protected $table = 'payslips';

    protected $fillable = [
        'staff_id',
        'pay_period_id',
        'basic_salary',
        'total_deductions',
        'total_taxes',
        'net_salary',
        'status',
        'notes',
        'payment_date',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function payPeriod()
    {
        return $this->belongsTo(PayPeriod::class);
    }
}
