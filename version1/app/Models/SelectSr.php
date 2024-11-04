<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelectSr extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'parent_id',
        'type'
    ];

    public function typeInfo()
{
    return $this->belongsTo(Status::class, 'type', 'id');
}

public function createdByInfo()
{
        return $this->belongsTo(User::class, 'created_by', 'id');
}

public function updatedByInfo()
{
        return $this->belongsTo(User::class, 'updated_by', 'id');
}

}
