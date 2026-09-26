<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalarySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'basic_salary_percentage',
        'da_percentage',
        'pf_wageceiling',
        'esi_wageceiling',
        'pf_caps',
        'epf_percentage',
        'esi_percentage',
    ];

    protected $casts = [
        'basic_salary_percentage' => 'decimal:2',
        'da_percentage'           => 'decimal:2',
        'pf_wageceiling'           => 'decimal:2',
        'esi_wageceiling'           => 'decimal:2',
          'pf_caps'          => 'decimal:2',
        'epf_percentage'          => 'decimal:2',
        'esi_percentage'          => 'decimal:2',
    ];
}