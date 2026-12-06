<?php

namespace App\Auth;

use Framework\Core\IIdentity;

class UserIdentity implements IIdentity
{
    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';

    private int $id;
    private string $username;
    private string $role;

    public function __construct(int $id, string $username, string $role)
    {
        $this->id = $id;
        $this->username = $username;
        $this->role = $role;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->username;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }
}
