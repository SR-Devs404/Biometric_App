<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceAkc extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'project_id',
        'inv_no',
        'total_amount',
        'discount',
        'grand_total',
        'remarks',
        'created_by',
        'updated_by',
        'status',
        'paid_date',
        'due_date',
        'paid_amount',
        'due_amount',
        'type',
        'total_amount_2',
        'received_amount'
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

public function invServiceInfo()
{
        return $this->hasMany(InvoiceServiceAkc::class, 'inv_id', 'id');
}

public function userInfo()
{
        return $this->belongsTo(User::class, 'user_id', 'id');
}
}
