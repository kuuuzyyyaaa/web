<?php
declare(strict_types=1);

$modules = get_loaded_extensions();
$count = 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Функции модулей PHP</title>
</head>
<body>
    <h1>Функции модулей PHP</h1>
    <?php foreach ($modules as $module): ?>
        <h2><?= htmlspecialchars($module) ?></h2>
        <?php $functions = get_extension_funcs($module); ?>
        <?php if ($functions): ?>
            <ul>
                <?php foreach ($functions as $name): ?>
                    <li><?= htmlspecialchars($name) ?></li>
                <?php endforeach; ?>
            </ul>
            <?php $count += count($functions); ?>
        <?php else: ?>
            <p>В этом модуле нет функций.</p>
        <?php endif; ?>
    <?php endforeach; ?>
    <p>Всего функций: <?= $count ?>.</p>
</body>
</html>
