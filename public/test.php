<?php

declare(strict_types=1);

require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

try {
    $database = new Database();
    $database->connect();

    echo "✅ Conectado com sucesso!";
} catch (Throwable $e) {
    echo "<pre>";
    echo $e->getMessage();
    echo "</pre>";
}