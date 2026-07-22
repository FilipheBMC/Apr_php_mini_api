<?php

// declare(strict_types=1);

// namespace App\Controllers;

// class UserController
// {
//     public function index(): void
//     {
//         echo "Lista de usuários";
//     }

//     public function show(): void
//     {
//         echo "Mostrar usuário";
//     }

//     public function create(): void
//     {
//         echo "Criar usuário";
//     }

//     public function store(): void
//     {
//         echo "Salvar usuário";
//     }

//     public function edit(): void
//     {
//         echo "Editar usuário";
//     }

//     public function update(): void
//     {
//         echo "Atualizar usuário";
//     }

//     public function delete(): void
//     {
//         echo "Excluir usuário";
//     }
// }

declare(strict_types=1);

namespace App\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use App\Repositories\UserRepository;

class UserController
{
    public function __construct(
        private UserRepository $repository
    ) {
    }

    public function index(): void
    {
        $users = $this->repository->findAll();

        var_dump($users);
    }

    public function show(int $id): void
    {
        $user = $this->repository->findById($id);

        var_dump($user);
    }

    public function store(): void
    {
        $user = new User(
        null,
        $_POST['name'],
        $_POST['email'],
        $_POST['password'],
        $_POST['role'],
        );

        $created = $this->repository->create($user);

        echo $created
            ? "Usuário criado com sucesso!"
            : "Erro ao criar usuário.";
    }

    // public function update(User $user): void
    // {
    //     $updated = $this->repository->update($user);

    //     echo $updated
    //         ? "Usuário atualizado!"
    //         : "Erro ao atualizar.";
    // }

    public function delete(int $id): void
    {
        $deleted = $this->repository->delete($id);

        echo $deleted
            ? "Usuário removido!"
            : "Erro ao remover.";
    }

    public function update(int $id): void
    {
        parse_str(file_get_contents('php://input'), $data);

        $user = new User(
            $id,
            $data['name'],
            $data['email'],
            $data['password'],
            $data['role']
        );

        $updated = $this->repository->update($user);

        echo $updated
            ? "Usuário atualizado com sucesso!"
            : "Erro ao atualizar usuário.";
    }
}