<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'full_name',
        'email',
        'phone',
        'email_verified_at',
        'password',
        'plain_password',
        'bio',
        'avatar',
        'banner',
        'introduce',
        'is_admin',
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
        'is_admin' => 'boolean',
    ];

    public function isAdmin()
    {
        return $this->is_admin;
    }

    public function config()
    {
        return $this->hasOne(UserConfig::class);
    }

    public function images()
    {
        return $this->hasMany(UserImage::class);
    }

    public function products()
    {
        return $this->hasMany(UserProduct::class);
    }

    public function socials()
    {
        return $this->hasMany(UserSocial::class);
    }

    public function videos()
    {
        return $this->hasMany(UserVideo::class);
    }
}
