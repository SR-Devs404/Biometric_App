<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InvoiceServiceAkc extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'inv_id',
        'description',
        'area',
        'rate',
        'amount',
        'total_amount',
        'grand_total',
        'remarks',
        'type',
        'created_by',
        'updated_by',
        'category',
        's_no',
        'discount',
        'project_id',
        'temp_id',
        'unit',
        'unit_2',
        'total_amount_2'
    ];

    public function invoiceInfo()
    {
        return $this->belongsTo(EstimateAkc::class, 'inv_id', 'id');
    }
}
