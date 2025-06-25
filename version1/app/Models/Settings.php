<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;
    protected $fillable = [
        'Name' ,
        'address' ,
        'created_at' ,
        'created_by' ,
        'updated_at' ,
        'estimation_prefix',
        'estimation_sufix',
        'invoice_prefix',
        'invoice_sufix',
        'preinvoice_prefix',
        'preinvoice_sufix',
        'icon_path',
        'icon_name' ,
        'updated_by', 
        'mobile',
        'email',
        'company',
        'website',
        'purchase_prefix',
        'order_prefix',
        'job_prefix',
        'gst_percentage',
        'invoice_count',
        'job_count',
        'live',
        'youtube_link',
        'dateFormate',
        'purchase_return_prefix',
        'purchase_return_suffix',
        'purchase_return_count',
        'purchase_order_prefix',
        'purchase_order_suffix',
        'purchase_order_count',
        'sales_open_prefix',
        'sales_open_suffix',
        'sales_open_count'
    ];
    
    public function userInfo()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function updatedByInfo()
       {
        return $this->belongsTo(User::class, 'updated_by', 'id');
        }
}