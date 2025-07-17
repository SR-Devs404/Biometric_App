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
        
        'icon_path',
        'icon_name' ,
        'updated_by', 
        'mobile',
        'email',
        'company',
        'website',
        'live',
        'youtube_link',
        'dateFormate',
        'api_url',
        'api_token',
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