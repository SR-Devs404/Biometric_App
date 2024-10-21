<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThemeColorPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'primaryColor',
        'hoverColor',
        'focusColor',
        'textColor',
        'created_by',
        'update_by',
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
