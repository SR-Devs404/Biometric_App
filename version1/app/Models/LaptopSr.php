<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaptopSr extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name' ,
  'order_date' ,
  'recived_date' ,
  'category' ,
  'mft' ,
  'Adv_amt' ,
  'Adv_date' ,
  'net_amt' ,
  'final_pay' ,
  'note' ,
  'status' ,
  'created_by',
  'updated_by',
  
       
    ];
}
