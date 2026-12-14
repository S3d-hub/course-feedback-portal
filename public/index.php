<?php
/**
 * Front controller: every request enters here.
 * Route format: index.php?route=controller/action  (e.g. feedback/edit&id=3)
 */
declare(strict_types=1);

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

require __DIR__ . '/../config/config.php';
spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = __DIR__ . "/../app/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});
require __DIR__ . '/../app/core/helpers.php';

$routes = [
    'auth/login'      => ['AuthController', 'login'],
    'auth/register'   => ['AuthController', 'register'],
    'auth/logout'     => ['AuthController', 'logout'],
    'feedback/index'  => ['FeedbackController', 'index'],
    'feedback/show'   => ['FeedbackController', 'show'],
    'feedback/create' => ['FeedbackController', 'create'],
    'feedback/edit'   => ['FeedbackController', 'edit'],
    'feedback/delete' => ['FeedbackController', 'delete'],
    'course/index'    => ['CourseController', 'index'],
    'course/create'   => ['CourseController', 'create'],
    'course/edit'     => ['CourseController', 'edit'],
    'course/delete'   => ['CourseController', 'delete'],
];

$route = $_GET['route'] ?? (current_user() ? 'feedback/index' : 'auth/login');

try {
    if (!isset($routes[$route])) {
        http_response_code(404);
        $title = 'Not found';
        require __DIR__ . '/../app/views/layout/header.php';
        require __DIR__ . '/../app/views/errors/404.php';
        require __DIR__ . '/../app/views/layout/footer.php';
        exit;
    }
    [$class, $method] = $routes[$route];
    (new $class())->$method();
} catch (PDOException $ex) {
    http_response_code(500);
    error_log($ex->getMessage());
    echo '<h1>Database error</h1><p>Check config/config.php and that the database script in database/schema.sql was imported.</p>';
}
