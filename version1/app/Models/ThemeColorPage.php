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
    ];
}
