<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const MASTER = 'master';
    public const ADMIN = 'admin';
    public const USER = 'user';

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

    public function isMaster(): bool
    {
        return $this->role === self::MASTER;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ADMIN || $this->role === self::MASTER;
    }

    public function roleLabel(): string
    {
        if ($this->role === self::MASTER) {
            return 'Administrador Mestre';
        }
        if ($this->role === self::ADMIN) {
            return 'Administrador';
        }
        return 'Participante';
    }
}
