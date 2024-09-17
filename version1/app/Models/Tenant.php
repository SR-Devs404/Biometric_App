<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'database_host',
        'database_username',
        'database_password',
        'database_name',
        'company',
        'email',
        'phone_no',
        'tech_id',
        'status'
    ];

    public function statusInfo()
{
    return $this->belongsTo(Status::class, 'status', 'id');
}

public function tenants()
{
    return $this->hasMany(Tenant::class, 'tech_id', 'id');
}


}
