<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
         'name',
    'username', // <-- Asegúrate de que esto esté
    'email',
    'password',
    'role',
    'avatar',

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
    public function organizacion()
{
    return $this->hasOne(Organizacion::class);
}
public function inscripciones()
{
    return $this->hasMany(Inscripcion::class);
}

public function atletas()
{
    return $this->hasMany(Atleta::class, 'organizacion_id');
}

 public function getIsAdminAttribute()
    {
        return $this->role === 'admin';
    }

    public function getIsOrganizacionAttribute()
    {
        return $this->role === 'organizacion';
    }


}
