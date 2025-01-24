<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'color','description','category'];


    public function categoryInfo(){

        return $this->belongsTo(StatusCategory::class, 'category', 'id');
    }
}
