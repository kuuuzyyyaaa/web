<?php
declare(strict_types=1);

/**
 * Выводит таблицу умножения.
 * @param int $cols Число столбцов.
 * @param int $rows Число строк.
 * @param string $color Цвет первой строки и первого столбца.
 * @return void
 */
function drawTable(int $cols, int $rows, string $color): void
{
    $color = htmlspecialchars($color);

    echo '<table><tbody>', PHP_EOL;
    for ($row = 1; $row <= $rows; $row++) {
        echo '<tr>', PHP_EOL;
        for ($col = 1; $col <= $cols; $col++) {
            $value = $row * $col;
            if ($row === 1 || $col === 1) {
                echo '<th style="background-color: ', $color, '">', $value, '</th>', PHP_EOL;
            } else {
                echo '<td>', $value, '</td>', PHP_EOL;
            }
        }
        echo '</tr>', PHP_EOL;
    }
    echo '</tbody></table>', PHP_EOL;
}

/**
 * Выводит меню с заданным расположением пунктов.
 * @param array $menu Пункты с ключами link и href.
 * @param bool $vertical Вертикальное расположение пунктов.
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void
{
    $class = 'menu';
    if (!$vertical) {
        $class .= ' horizontal';
    }

    echo '<ul class="', $class, '">', PHP_EOL;
    foreach ($menu as $item) {
        $href = htmlspecialchars($item['href']);
        $link = htmlspecialchars($item['link']);
        echo '<li><a href="', $href, '">', $link, '</a></li>', PHP_EOL;
    }
    echo '</ul>', PHP_EOL;
}
