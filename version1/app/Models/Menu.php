<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $fillable = [
        'menuHeader', 
        'name', 
        'slug', 
        'url', 
        'icon', 
        'parent_id', 
        'order', 
        'target',
        'super_admin',
        'status'
    ];

    public function submenus()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function statusInfo(){
        return $this->belongsTo(Status::class, 'status', 'id');
    }
}
