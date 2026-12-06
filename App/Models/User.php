<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

class User extends Model implements IIdentity
{
    protected static ?string $tableName = 'users';

    public ?int $id = null;
    public ?string $username = null;
    public ?string $passwordHash = null;
    public ?string $name = null;
    public ?string $role = 'user';

    protected static ?array $fillable = [
        'username',
        'name',
    ];

    public function getName(): string
    {
        return $this->name ?? '';
    }

    public function getId(): int
    {
        return (int)$this->id;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
