<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountDetails extends Model
{
    use HasFactory;
    
    protected $fillable = [
        
        'entryid',
        'payDate',
  'payUser',
  'payMode',
  'amount',
  'accountMode',
  'type',
  'created_by',
  'updated_by',
  'note',
       
    ];
    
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
            return $this->belongsTo(LaptopSr::class, 'entryid', 'id');
        }
        public function laptopInfo()
        {
            return $this->belongsTo(LaptopDetails::class, 'entryid', 'id');
        }
}
