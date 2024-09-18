<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;


class Technology extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'menu',
        'sub_menu'
    ];

    public function techRoles()
{
    
    return $this->hasMany(TechnologyRole::class, 'tech_id', 'id');
}

public function tenants()
{
    return $this->hasMany(Tenant::class, 'tech_id', 'id');
}



}
