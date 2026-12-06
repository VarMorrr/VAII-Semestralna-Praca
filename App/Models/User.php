<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected static ?array $fillable = ['username'];

    public ?int $id = null;
    public ?string $username = null;
    public ?string $passwordHash = null;
    public ?string $role = null;

    public static function findByUsername(string $username): ?User
    {
        $users = static::getAll('username = ?', [$username], limit: 1);
        return $users[0] ?? null;
    }
}
