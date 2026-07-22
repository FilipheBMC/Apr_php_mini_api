<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private string $host = "localhost";
    private int $port = 5432;
    private string $dbName = "mini_project";
    private string $dbUser = "postgres";
    private string $dbPass = "0000";

    private ?PDO $connection = null;

    public function connect(): PDO
    {
        if ($this->connection === null) {
            $dsn = sprintf(
                "pgsql:host=%s;port=%d;dbname=%s",
                $this->host,
                $this->port,
                $this->dbName
            );
        
             try {

                $this->connection = new PDO(
                    $dsn,
                    $this->dbUser,
                    $this->dbPass
                );

                $this->connection->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

                $this->connection->setAttribute(
                    PDO::ATTR_DEFAULT_FETCH_MODE,
                    PDO::FETCH_ASSOC
                );

            } catch (PDOException $e) {
                die("Erro ao conectar ao banco: " . $e->getMessage());
            }
        }

        return $this->connection;
    }
}