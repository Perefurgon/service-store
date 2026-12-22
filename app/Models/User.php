<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/** Пользователь сайта. Пароль хранится только в виде хэша (приведение типа hashed). */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    protected $fillable = ['username', 'email', 'password', 'display_name'];

    protected $hidden = ['password', 'remember_token'];

    /** Значения по умолчанию для нового объекта (такие же, как в миграции). */
    protected $attributes = ['enabled' => true];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'enabled' => 'boolean',
        ];
    }

    /** @return BelongsToMany<Role, $this> */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /** @return HasMany<Review, $this> */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Избранные сервисы (промежуточная таблица favorites).
     *
     * @return BelongsToMany<Service, $this>
     */
    public function favorites(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'favorites')->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return $this->roles->contains('name', Role::ADMIN);
    }

    /** Имя для показа на сайте: отображаемое, а если его нет, то логин. */
    protected function visibleName(): Attribute
    {
        return Attribute::get(fn (): string => $this->display_name ?: $this->username);
    }
}
