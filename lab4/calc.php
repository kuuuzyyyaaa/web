<?php
declare(strict_types=1);

$num1 = '';
$num2 = '';
$operator = '+';
$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = trim((string) filter_input(INPUT_POST, 'num1'));
    $num2 = trim((string) filter_input(INPUT_POST, 'num2'));
    $operator = trim((string) filter_input(INPUT_POST, 'operator'));
    $left = filter_var($num1, FILTER_VALIDATE_FLOAT);
    $right = filter_var($num2, FILTER_VALIDATE_FLOAT);

    if ($left === false || $right === false) {
        $error = 'Введите два числа.';
    } else {
        switch ($operator) {
            case '+':
                $result = $left + $right;
                break;
            case '-':
                $result = $left - $right;
                break;
            case '*':
                $result = $left * $right;
                break;
            case '/':
                if ($right === 0.0) {
                    $error = 'На ноль делить нельзя.';
                } else {
                    $result = $left / $right;
                }
                break;
            default:
                $error = 'Выберите поддерживаемый оператор.';
        }
    }
}
?>
<!-- Область основного контента -->
<?php if ($error !== ''): ?>
  <p><?= $error ?></p>
<?php elseif ($result !== null): ?>
  <p>Результат: <?= $result ?></p>
<?php endif; ?>

<form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>" method="post">
  <p><label for="num1">Число 1</label><br>
    <input type="number" step="any" name="num1" id="num1" value="<?= htmlspecialchars($num1) ?>" required>
  </p>

  <p><label for="operator">Оператор</label><br>
    <select name="operator" id="operator">
      <option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
      <option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
      <option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
      <option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
    </select>
  </p>

  <p><label for="num2">Число 2</label><br>
    <input type="number" step="any" name="num2" id="num2" value="<?= htmlspecialchars($num2) ?>" required>
  </p>

  <button type="submit">Считать!</button>
</form>

<script>
  document.querySelectorAll('#num1, #num2').forEach(function (input) {
    input.addEventListener('keydown', function (e) {
      if (e.key === 'e' || e.key === 'E' || e.key === '+') {
        e.preventDefault();
      }
    });
  });
</script>
