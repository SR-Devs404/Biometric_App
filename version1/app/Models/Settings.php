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
        'company'
    ];
    public function statusInfo()
    {
        return $this->belongsTo(Status::class, 'status', 'id');
    }
    public function headerInfo()
    {
        return $this->belongsTo(Headerpage::class, 'headerid', 'id');
    }
    public function userInfo()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function updatedByInfo()
       {
        return $this->belongsTo(User::class, 'updated_by', 'id');
        }
}