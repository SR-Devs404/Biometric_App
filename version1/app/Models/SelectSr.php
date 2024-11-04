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
    return $this->belongsTo(CommonData::class, 'type', 'id');
}

public function parent()
    {
        return $this->belongsTo(SelectSr::class, 'parent_id');
    }

}
