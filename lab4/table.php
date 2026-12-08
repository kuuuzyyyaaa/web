<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';

$cols = 10;
$rows = 10;
$color = '#ffff00';
$tableLimit = 50;
$invalidSize = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cols = abs((int) filter_input(INPUT_POST, 'cols'));
    $rows = abs((int) filter_input(INPUT_POST, 'rows'));
    $color = filter_input(INPUT_POST, 'color') ?: '';
    $color = strtolower(trim(strip_tags($color)));

    $invalidSize = $cols > $tableLimit || $rows > $tableLimit;
    if ($cols === 0 || $cols > $tableLimit) {
        $cols = 10;
    }
    if ($rows === 0 || $rows > $tableLimit) {
        $rows = 10;
    }
    if (!preg_match('/^#[0-9a-f]{6}$/D', $color)) {
        $color = '#ffff00';
    }
}
?>
<!-- Область основного контента -->
<form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="post">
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
<?php if ($invalidSize): ?>
  <p>Введите размеры от 1 до <?= $tableLimit ?>.</p>
<?php endif; ?>
<br>
<!-- Таблица -->
<?php drawTable($cols, $rows, $color); ?>
