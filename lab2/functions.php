<?php
declare(strict_types=1);

/**
 * Меняет местами значения двух целочисленных переменных.
 * @param int $a Первая переменная.
 * @param int $b Вторая переменная.
 * @return void
 */
$swap = function (int &$a, int &$b): void {
   
    $temp = $a;
    $a = $b;
    $b = $temp;
};

/**
 * Применяет функцию к каждому элементу массива.
 * @param array $arr Исходный массив.
 * @param callable $callback Функция для обработки элемента.
 * @return array Массив обработанных значений с исходными ключами.
 */
function map(array $arr, callable $callback): array
{
    $result = [];
    foreach ($arr as $key => $value) {
        $newValue = $callback($value);
        $result[$key] = $newValue;
    }
    return $result;
}

$a = 5;
$b = 8;
$swap($a, $b);

$numbers = [1, 2, 3, 4, 5];
/**
 * Возводит целое число в квадрат.
 * @param int $num Исходное число.
 * @return int Квадрат числа.
 */
$square = fn(int $num): int => $num * $num;
$squares = map($numbers, $square);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Работа с функциями</title>
</head>
<body>
    <h1>Работа с функциями</h1>
    <p>До обмена: $a = 5, $b = 8.</p>
    <p>После обмена: $a = <?= $a ?>, $b = <?= $b ?>.</p>
    <p>Исходные числа: <?= implode(', ', $numbers) ?>.</p>
    <p>Квадраты чисел: <?= implode(', ', $squares) ?>.</p>
</body>
</html>
