<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LaptopSr extends Model
{
    use HasFactory;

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
}
