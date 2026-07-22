<?php
declare(strict_types= 1);

namespace App\Migrations;

use PDO;

class UserTable
{
    public function up(PDO $pdo): void
    {
        $pdo->exec("
            
            CREATE TABLE users(
            id SERIAL PRIMARY KEY,
            name VARCHAR(20),
            email VARCHAR(30) UNIQUE,
            password VARCHAR(255),
            role VARCHAR(13)
        
            )");
    }
}