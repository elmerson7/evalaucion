<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Api\AuthController;
use App\Api\AuthMiddleware;
use App\Api\Response;
use App\Api\Router;
use App\Api\TaskController;
use App\Application\Bus;
use App\Application\Command\CompleteTaskCommand;
use App\Application\Command\CompleteTaskHandler;
use App\Application\Command\CreateTaskCommand;
use App\Application\Command\CreateTaskHandler;
use App\Application\Command\DeleteTaskCommand;
use App\Application\Command\DeleteTaskHandler;
use App\Application\Command\RegisterUserCommand;
use App\Application\Command\RegisterUserHandler;
use App\Application\Command\UpdateTaskCommand;
use App\Application\Command\UpdateTaskHandler;
use App\Application\Query\ListTasksQuery;
use App\Application\Query\ListTasksQueryHandler;
use App\Application\Query\LoginQuery;
use App\Application\Query\LoginQueryHandler;
use App\Domain\DomainException;
use App\Infrastructure\Auth\JwtService;
use App\Infrastructure\Auth\PasswordHasher;
use App\Infrastructure\Database\Connection;
use App\Infrastructure\Repository\TaskRepositoryMySql;
use App\Infrastructure\Repository\UserRepositoryMySql;

$config = require __DIR__ . '/../config.php';

$pdo = Connection::fromConfig($config);

$users = new UserRepositoryMySql($pdo);
$tasks = new TaskRepositoryMySql($pdo);
$hasher = new PasswordHasher();
$jwt = new JwtService($config['jwt_secret'], $config['jwt_ttl']);

$bus = new Bus();
$bus->register(RegisterUserCommand::class, new RegisterUserHandler($users, $hasher));
$bus->register(LoginQuery::class, new LoginQueryHandler($users, $hasher));
$bus->register(CreateTaskCommand::class, new CreateTaskHandler($tasks));
$bus->register(UpdateTaskCommand::class, new UpdateTaskHandler($tasks));
$bus->register(CompleteTaskCommand::class, new CompleteTaskHandler($tasks));
$bus->register(DeleteTaskCommand::class, new DeleteTaskHandler($tasks));
$bus->register(ListTasksQuery::class, new ListTasksQueryHandler($tasks));

$auth = new AuthMiddleware($jwt);
$authController = new AuthController($bus, $jwt);
$taskController = new TaskController($bus, $auth);

$router = new Router();
$router->post('/api/register', fn () => $authController->register(body()));
$router->post('/api/login', fn () => $authController->login(body()));
$router->get('/api/tasks', fn () => $taskController->index());
$router->post('/api/tasks', fn () => $taskController->store(body()));
$router->put('/api/tasks/{id}', fn (array $params) => $taskController->update((int) $params['id'], body()));
$router->patch('/api/tasks/{id}/complete', fn (array $params) => $taskController->complete((int) $params['id']));
$router->delete('/api/tasks/{id}', fn (array $params) => $taskController->destroy((int) $params['id']));

function body(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '', true);

    return is_array($data) ? $data : [];
}

function cors(): void
{
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: Authorization, Content-Type');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
}

cors();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    $router->dispatch(
        $_SERVER['REQUEST_METHOD'],
        parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/',
    );
} catch (DomainException $e) {
    Response::error($e->getMessage(), $e->getCode() ?: 400);
} catch (\Throwable) {
    Response::error('Error interno del servidor', 500);
}