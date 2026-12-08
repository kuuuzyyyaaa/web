<?php
declare(strict_types=1);

$cols = 10;
$rows = 10;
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
    echo '<table><tbody>';
    for ($row = 1; $row <= $rows; $row++) {
        echo '<tr>';
        for ($col = 1; $col <= $cols; $col++) {
            $value = $row * $col;
            if ($row === 1 || $col === 1) {
                echo "<th>$value</th>";
            } else {
                echo "<td>$value</td>";
            }
        }
        echo '</tr>';
    }
    echo '</tbody></table>';
    ?>
</body>
</html>
