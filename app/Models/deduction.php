<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deduction extends Model
{
    use SoftDeletes;

    // Nama tabel (jika berbeda dari default "deductions")
    protected $table = 'deductions';

    // Fields yang boleh diisi massal
    protected $fillable = [
        'name',
        'amount',
        'description'
    ];

    // Casting field ke tipe data yang sesuai
    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];
}
