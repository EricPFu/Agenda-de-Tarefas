<?php
declare(strict_types=1);

use App\Core\Database;
use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\TaskController;

session_start();

require dirname(__DIR__) . '/app/Core/helpers.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = dirname(__DIR__) . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

try {
    $pdo = Database::getInstance()->getConnection();
    $auth = new AuthController($pdo);
    $tasks = new TaskController($pdo);

    $router = new Router();
    $router->get('/', fn() => \App\Core\Auth::check() ? redirect('/dashboard') : redirect('/login'));

    $router->get('/login', fn() => $auth->showLogin());
    $router->post('/login', fn() => $auth->login());
    $router->get('/register', fn() => $auth->showRegister());
    $router->post('/register', fn() => $auth->register());
    $router->post('/logout', fn() => $auth->logout());

    $router->get('/dashboard', fn() => $tasks->dashboard());
    $router->get('/tasks/create', fn() => $tasks->createForm());
    $router->post('/tasks/create', fn() => $tasks->store());
    $router->get('/tasks/edit', fn() => $tasks->editForm());
    $router->post('/tasks/edit', fn() => $tasks->update());
    $router->post('/tasks/toggle', fn() => $tasks->toggle());
    $router->post('/tasks/delete', fn() => $tasks->delete());

    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (PDOException $exception) {
    http_response_code(500);
    error_log($exception->getMessage());
    echo '<h1>Erro ao conectar ao banco de dados</h1><p>Confira as configurações em config/config.php e importe o arquivo database/taskmanager.sql.</p>';
} catch (Throwable $exception) {
    http_response_code(500);
    error_log((string) $exception);
    echo '<h1>Ocorreu um erro inesperado.</h1><p>Consulte o log do PHP para mais detalhes.</p>';
}
