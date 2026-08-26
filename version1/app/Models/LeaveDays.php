<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveDays extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_id',
        'day',
        'month',
        'year',
        'note',
    ];
    public function leaveInfo()
    {
        return $this->belongsTo(Leave::class, 'leave_id', 'id');
    }

}
