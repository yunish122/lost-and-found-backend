<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'mail', 'pass', 'confirmPassword', 'phNum'])]
#[Hidden(['pass', 'confirmPassword', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pass' => 'hashed',
            'confirmPassword' => 'hashed',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'pass';
    }

    public function borrowReqs(): HasMany
    {
        return $this->hasMany(BorrowReq::class, 'user_id');
    }

    public function borrowItems(): HasMany
    {
        return $this->hasMany(BorrowItem::class, 'user_id');
    }
}
