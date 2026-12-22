<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** Роль пользователя. */
class Role extends Model
{
    public const USER = 'ROLE_USER';

    public const ADMIN = 'ROLE_ADMIN';

    public $timestamps = false;

    protected $fillable = ['name'];

    /** @return BelongsToMany<User, $this> */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }
}
