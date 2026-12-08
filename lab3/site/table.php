<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require __DIR__ . '/inc/data.inc.php';

$sizeOptions = ['options' => ['min_range' => 1, 'max_range' => $tableLimit]];
$cols = filter_input(INPUT_GET, 'cols', FILTER_VALIDATE_INT, $sizeOptions);
$rows = filter_input(INPUT_GET, 'rows', FILTER_VALIDATE_INT, $sizeOptions);
$color = filter_input(INPUT_GET, 'color', FILTER_VALIDATE_REGEXP, [
    'options' => ['regexp' => '/^#[0-9a-f]{6}$/iD'],
]);

$invalidInput = $cols === false || $rows === false || $color === false;
$cols = $cols ?: $tableCols;
$rows = $rows ?: $tableRows;
$color = $color ?: $tableColor;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Таблица умножения</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <!-- Верхняя часть страницы -->
    <?php require __DIR__ . '/inc/top.inc.php'; ?>
    <!-- Верхняя часть страницы -->
  </header>
  <section>
    <!-- Заголовок -->
    <h1>Таблица умножения</h1>
    <!-- Заголовок -->
    <!-- Область основного контента -->
    <form method="get">
      <label for="cols">Количество колонок:</label>
      <br>
      <input id="cols" name="cols" type="number" min="1" max="<?= $tableLimit ?>" value="<?= $cols ?>" required>
      <br>
      <label for="rows">Количество строк:</label>
      <br>
      <input id="rows" name="rows" type="number" min="1" max="<?= $tableLimit ?>" value="<?= $rows ?>" required>
      <br>
      <label for="color">Цвет:</label>
      <br>
      <input id="color" name="color" type="color" value="<?= $color ?>" list="listColors">
      <datalist id="listColors">
        <option value="#ff0000"></option>
        <option value="#00ff00"></option>
        <option value="#0000ff"></option>
      </datalist>
      <br>
      <br>
      <input type="submit" value="Создать">
    </form>
    <?php if ($invalidInput): ?>
      <p>Введите размеры от 1 до <?= $tableLimit ?> и выберите цвет.</p>
    <?php endif; ?>
    <br>
    <!-- Таблица -->
    <?php getTable($cols, $rows, $color); ?>
    <!-- Таблица -->
    <!-- Область основного контента -->
  </section>
  <nav>
    <?php require __DIR__ . '/inc/menu.inc.php'; ?>
  </nav>
  <footer>
    <!-- Нижняя часть страницы -->
    <?php require __DIR__ . '/inc/bottom.inc.php'; ?>
    <!-- Нижняя часть страницы -->
  </footer>
</body>
</html>
