<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class EstimateAkc extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'est_no',
        'total_amount',
        'grand_total',
        'remarks',
        'created_by',
        'updated_by',
        'status',
        'advance_amount',
        'project_id',
        'discount',
        'type'
    ];

    public function statusInfo()
{
    return $this->belongsTo(Status::class, 'status', 'id');
}

public function createdByInfo()
{
        return $this->belongsTo(User::class, 'created_by', 'id');
}

public function updatedByInfo()
{
        return $this->belongsTo(User::class, 'updated_by', 'id');
}

public function clientInfo(){
    return $this->belongsTo(User::class, 'user_id', 'id');

}

public function estServiceInfo()
{
        return $this->hasMany(EstimateServiceAkc::class, 'est_id', 'id');
}

public function userInfo()
{
        return $this->belongsTo(User::class, 'user_id', 'id');
}

public function invServiceInfo()
{
        return $this->hasMany(EstimateServiceAkc::class, 'est_id', 'id');
}

}
