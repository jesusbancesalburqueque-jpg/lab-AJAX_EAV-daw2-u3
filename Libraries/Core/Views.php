<?php

class Views
{
    public function render(object $controller, string $view, array $data = []): void
    {
        $folder = str_replace('Controller', '', get_class($controller));
        if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $view)) {
            throw new InvalidArgumentException('Vista no válida.');
        }

        $viewPath = APP_ROOT . '/Views/' . $folder . '/' . $view . '.php';
        if (!is_file($viewPath)) {
            throw new RuntimeException('Vista no encontrada.');
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require APP_ROOT . '/Views/layouts/main.php';
    }
}
