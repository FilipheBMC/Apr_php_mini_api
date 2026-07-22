<?php
declare(strict_types= 1);

namespace App\Core;

use App\Controllers\UserController;
use App\Core\Database;
use App\Repositories\UserRepository;

class Application{
    private Router $router;
    public function __construct(){
        $this->router = new Router();
    }

    public function run(): void {
        $database = new Database();
        $pdo = $database->connect();
        $repository = new UserRepository($pdo);
        $userController = new UserController($repository);


        $this->router->get('/', function () {
            echo "Home";
        });

        // Pegando todos os usuarios
        $this->router->get('/users', function () use ($userController) {
            $userController->index();
        });

        // Deletando usuario
        $this->router->delete('/users', function () use ($userController) {
            $id = (int) $_GET['id'];
            $userController->delete($id);
        });

        // Registrando usuário
        $this->router->post('/user', function () use ($userController){
            $userController->store();
        });

        // Atualizando usuário
        $this->router->put('/users', function () use ($userController) {

            if (!isset($_GET['id'])) {
                http_response_code(400);
                echo "ID não informado.";
                return;
            }

            $userController->update((int) $_GET['id']);
        });

        // Buscando usuário por ID
        $this->router->get('/user', function () use ($userController){
            $id = (int) $_GET['id'];
            $userController->show($id);
        });

        $this->router->dispatch();
    }

}