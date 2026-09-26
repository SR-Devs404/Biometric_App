<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayRollItems extends Model
{
    use HasFactory;

    protected $fillable = [
        'pr_id',
        'user_id',
        'base_amount',
        'basic_amount',
        'da_amount',
        'conveyance_amount',
        'medical_amount',
        'hra_amount',
        'pf_amount',
        'esi_amount',
        'pt_amount',
        'tds_amount',
        'ot_amount',
        'ed_amount',
        'advance_amount',
        'net_amount',
        'deduction_amount',
        'total_amount',
        'total_days',
        'p_total_days',
        'leave_days',
        'created_by',
        'updated_by'
    ];

    public function createdByInfo()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function updatedByInfo()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function userInfo()
    {
        return $this->belongsTo(Employee::class, 'user_id', 'id');
    }

    public function payrollInfo()
    {
        return $this->belongsTo(PayRoll::class, 'pr_id', 'id');
    }
}