<?php

declare(strict_types=1);

namespace App\Models;
use App\Enums\UserRole;

class User
{
    private ?int $id;
    private string $name;
    private string $email;
    private string $password;
    private string $userRole;

    public function __construct(
        ?int $id,
        string $name,
        string $email,
        string $password,
        string $userRole
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->userRole = $userRole;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getUserRole(): string
    {
        return $this->userRole;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function setUserRole(string $userRole): void
    {
        $this->userRole = $userRole;
    }
}