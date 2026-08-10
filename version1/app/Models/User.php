<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'role_id',
        'profile_image',
        'menu',
        'sub_menu',
        'is_active',
        'user_id',
        'type',
        'option',
        'created_by',
        'updated_by',
        'company',
        'contact_no',
        'contact_person',
        'address',
        'zip_code',
        'mobile_no',
        'gst_no',
        'billing_name',
        'billing_address',
        'billing_mobile',
        'otp',
        'otp_expires_at',
        'theme',
        'agreement',
        'job_id',
        'emp_id',
         'notify',
        'voice',
         'privilege',
         'branch',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'menu' => 'array',
        'sub_menu' => 'array',
        'option' => 'array'
    ];

    public function statusInfo()
{
    return $this->belongsTo(Status::class, 'status', 'id');
}

public function roleInfo()
{
    return $this->belongsTo(Role::class, 'role_id', 'id');
}

public function createdByInfo()
{
        return $this->belongsTo(User::class, 'created_by', 'id');
}

public function updatedByInfo()
{
        return $this->belongsTo(User::class, 'updated_by', 'id');
}

public function bankInfo()
{
        return $this->hasMany(BankDetails::class, 'user_id', 'id');
}
}
