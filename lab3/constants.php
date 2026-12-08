<?php
declare(strict_types=1);

$groups = get_defined_constants(true);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Константы PHP</title>
</head>
<body>
    <h1>Константы PHP</h1>
    <?php foreach ($groups as $group => $constants): ?>
        <h2><?= htmlspecialchars($group) ?></h2>
        <pre><?php
        foreach ($constants as $name => $value) {
            echo htmlspecialchars($name . ' = ' . var_export($value, true)), PHP_EOL;
        }
        ?></pre>
    <?php endforeach; ?>
</body>
</html>
