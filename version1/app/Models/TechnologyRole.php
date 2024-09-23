<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TechnologyRole extends Model
{
    use HasFactory;

    protected $fillable = [
        'tech_id',
        'role',
        'created_by',
        'updated_by',
        'menu',
        'sub_menu',
        'is_active'
    ];

    protected $casts = [
        'menu' => 'array',
        'sub_menu' => 'array',

    ];
    public function techRoles()
{
    return $this->hasMany(TechnologyRole::class, 'tech_id', 'id');
}

public function tech()
{
    return $this->belongsTo(Technology::class, 'tech_id', 'id');
}

}
