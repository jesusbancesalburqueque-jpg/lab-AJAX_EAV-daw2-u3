<?php

spl_autoload_register(function (string $className): void {
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*$/', $className)) {
        return;
    }

    foreach (['Libraries/Core', 'Models'] as $directory) {
        $path = APP_ROOT . '/' . $directory . '/' . $className . '.php';
        if (is_file($path)) {
            require_once $path;
            return;
        }
    }
});
