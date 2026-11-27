<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Laboratorio EAV', ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <nav>
        <a href="<?= BASE_URL ?>/">Inicio</a>
        <a href="<?= BASE_URL ?>/productos">Productos</a>
    </nav>
    <main><?= $content ?></main>
</body>
</html>
