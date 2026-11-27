<?php

$path = trim((string) ($_GET['url'] ?? ''), '/');
$segments = $path === '' ? [] : explode('/', $path);
$controllerPart = $segments[0] ?? 'Home';
$method = $segments[1] ?? 'index';

if (preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $controllerPart)
    && preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $method)) {
    $className = ucfirst($controllerPart) . 'Controller';
    $controllerPath = APP_ROOT . '/Controllers/' . $className . '.php';

    if (is_file($controllerPath)) {
        require_once $controllerPath;
        $controller = new $className();

        if (method_exists($controller, $method)) {
            $action = new ReflectionMethod($controller, $method);
            if ($action->isPublic()
                && $action->getDeclaringClass()->getName() === $className) {
                $controller->$method(...array_slice($segments, 2));
                return;
            }
        }
    }
}

http_response_code(404);
require_once APP_ROOT . '/Controllers/ErrorController.php';
(new ErrorController())->index();
