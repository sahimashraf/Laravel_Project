<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    //role relation
    public function role(){

        return $this->belongsTo(Role::class);
    }
    //transaction relation
    public function transations(){
        return $this->hasMany(Transaction::class);
    }
    //report relation
    public function reports(){
        return $this->hasMany(Report::class);
    }
    //Helper: check if Admin
public function isAdmin(): bool
{
    return $this->role_id === 1;
}

public function isUser() {
    return $this->role_id === 2;
}

    protected static function booted()
{
    static::creating(function ($user) {
        if (!$user->role_id) {
            $user->role_id = 2; // normal user
        }
    });
}
}
