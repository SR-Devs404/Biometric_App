<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstimateServiceAkc extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'est_id',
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
        'status',
        'category',
        's_no',
        'discount',
        'project_id',
        'temp_id',
        'unit'
    ];

    public function estimateInfo()
    {
        return $this->belongsTo(EstimateAkc::class, 'est_id', 'id');
    }
}
