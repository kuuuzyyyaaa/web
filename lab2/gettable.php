<?php
declare(strict_types=1);

/**
 * Выводит таблицу умножения и возвращает число вызовов функции.
 * @param int $cols Число столбцов.
 * @param int $rows Число строк.
 * @param string $color Цвет первой строки и первого столбца.
 * @return int Число вызовов.
 */
function getTable(int $cols = 10, int $rows = 10, string $color = 'yellow'): int
{
    static $count = 0;
    $count++;
    $color = htmlspecialchars($color);

    echo '<table><tbody>';
    for ($row = 1; $row <= $rows; $row++) {
        echo '<tr>';
        for ($col = 1; $col <= $cols; $col++) {
            $value = $row * $col;
            if ($row === 1 || $col === 1) {
                echo "<th style='background-color: $color'>$value</th>";
            } else {
                echo "<td>$value</td>";
            }
        }
        echo '</tr>';
    }
    echo '</tbody></table>';

    return $count;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Таблица умножения</title>
    <style>
        table {
            border: 2px solid black;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid black;
        }

        th {
            background-color: yellow;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Таблица умножения</h1>
    <?php
    getTable(5, 6, 'red');
    echo '<hr>';
    getTable();
    echo '<hr>';
    getTable(8);
    echo '<hr>';
    $total = getTable(5, 5);
    ?>
    <hr>
    <p>Таблица была отрисована <?= $total ?> раза</p>
</body>
</html>
