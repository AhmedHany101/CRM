<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable ,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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
    ];
    public function userdata()
    {
        return $this->hasOne(UserData::class,'user_id');
    }
    public function salary()
    {
        return $this->hasOne(Salary::class,'user_id');
    }
    public function files()
    {
        return $this->hasMany(UserFiles::class,'user_id');
    }
    public function roles()
    {
        return $this->hasOne(Roles::class,'user_id');
    }
    public function loginHistory()
{
    return $this->hasMany(LoginHistory::class);
}
}
