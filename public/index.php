<?php

declare(strict_types=1);

// require_once __DIR__ . '/../app/Core/Application.php';
// require_once __DIR__ .'/../app/core/Router.php';
// require_once __DIR__ .'/../app/controllers/UserController.php';
// require_once __DIR__ .'/../app/repositories/UserRepository.php';
// require_once __DIR__ .'/../app/services/UserService.php';
// require_once __DIR__ .'/../app/core/Database.php';
// require_once __DIR__ .'/../app/migrations/UserTable.php';
// require_once __DIR__ .'/../app/models/User.php';
// require_once __DIR__ . '/../app/enums/UserRole.php';

spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    if (str_starts_with($class, $prefix)) {
        $relativeClass = substr($class, strlen($prefix));

        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }
});

use App\Core\Application;

$app = new Application();

$app->run();