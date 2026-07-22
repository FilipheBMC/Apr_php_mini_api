<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use App\Enums\UserRole;
use PDO;

class UserRepository
{
    public function __construct(
        private PDO $pdo
    ) {
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM users");

        $users = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

            $users[] = new User(
                (int) $row['id'],
                $row['name'],
                $row['email'],
                $row['password'],
                $row['role']
            );
        }

        return $users;
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM users WHERE id = :id"
        );

        $stmt->execute([
            ':id' => $id
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new User(
            (int) $row['id'],
            $row['name'],
            $row['email'],
            $row['password'],
            $row['role']
        );
    }

    public function create(User $user): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO users(name, email, password, role)
             VALUES(:name, :email, :password, :role)"
        );

        return $stmt->execute([
            ':name'     => $user->getName(),
            ':email'    => $user->getEmail(),
            ':password' => $user->getPassword(),
            ':role'     => $user->getUserRole()
        ]);
    }

    public function update(User $user): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE users
             SET
                name = :name,
                email = :email,
                password = :password,
                role = :role
             WHERE id = :id"
        );

        return $stmt->execute([
            ':id'       => $user->getId(),
            ':name'     => $user->getName(),
            ':email'    => $user->getEmail(),
            ':password' => $user->getPassword(),
            ':role'     => $user->getUserRole()
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM users WHERE id = :id"
        );

        return $stmt->execute([
            ':id' => $id
        ]);
    }
}