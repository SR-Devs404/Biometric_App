<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaptopDetails extends Model
{
    use HasFactory;

    protected $fillable = [
        'laptop_id',
  'name',
  'serial_no',
  'config',
  'cost',
  'selling_price',
  'customer_name',
  'mobile',
  'selling_date',
  'status',  
  'created_by',
  'updated_by',
  'note',
       
    ];
}
