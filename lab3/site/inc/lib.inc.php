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
    $color = htmlspecialchars($color, ENT_QUOTES, 'UTF-8');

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

    return $count;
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
        $href = htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8');
        $link = htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8');
        echo '<li><a href="', $href, '">', $link, '</a></li>', PHP_EOL;
    }
    echo '</ul>', PHP_EOL;
}
