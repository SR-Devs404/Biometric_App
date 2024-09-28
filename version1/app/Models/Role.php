<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'role',
        'menu',
        'sub_menu',
        'created_by',
        'updated_by',
        'is_active',
        'status',
        'option',
        'type'
    ];

    protected $casts = [
        'menu' => 'array',
        'sub_menu' => 'array',
        'option' => 'array'

    ];
    public function optionInfo()
{
    return $this->belongsTo(Options::class, 'option', 'id');
}
}
