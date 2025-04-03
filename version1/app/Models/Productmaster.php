<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productmaster extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'hsncode',
        'categoryid',
        'gstid',
        'brand',
        'unit',
        'rate',
        'created_by',
        'updated_by',
        'status',
        'sgst',
        'cgst',
        'gst',
        'igst'
    ];
    public function statusInfo()
    {
        return $this->belongsTo(Status::class, 'status', 'id');
    }
    public function userInfo()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function updatedByInfo()
       {
        return $this->belongsTo(User::class, 'updated_by', 'id');
        }
    public function categoryInfo()
        {
            return $this->belongsTo(Productcategory::class, 'categoryid', 'id');
        }
     public function gstInfo()
           {
            return $this->belongsTo(Gstpage::class, 'gstid', 'id');
            }
}
