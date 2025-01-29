<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaptopDetails extends Model
{
    use HasFactory;

    protected $fillable = [
        'laptop_id',
        'recived_date',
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
    public function EntryInfo()
        {
            return $this->belongsTo(LaptopSr::class, 'laptop_id', 'id');
        }
}
