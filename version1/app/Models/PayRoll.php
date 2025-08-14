<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayRoll extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pr_no',
        'pr_from',
        'pr_to',
        'pr_amount',
        'created_by',
        'updated_by',
        'pr_edit',
        'deleted_by'
    ];

public function createdByInfo()
{
        return $this->belongsTo(User::class, 'created_by', 'id');
}

public function updatedByInfo()
{
        return $this->belongsTo(User::class, 'updated_by', 'id');
}

public function prItemInfo(){

        return $this->hasMany(PayRollItems::class, 'pr_id', 'id');
}


}

