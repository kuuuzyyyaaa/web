<?php
declare(strict_types=1);

$labs = [
    'Лабораторная работа №1' => [
        ['lab1/vars.php', 'Переменные (vars.php)'],
        ['lab1/if.php', 'Условие if (if.php)'],
        ['lab1/switch.php', 'Оператор switch (switch.php)'],
        ['lab1/match.php', 'Выражение match (match.php)'],
        ['lab1/array.php', 'Массивы (array.php)'],
        ['lab1/constamt.php', 'Константы (constamt.php)'],
    ],
    'Лабораторная работа №2' => [
        ['lab2/for.php', 'Цикл for (for.php)'],
        ['lab2/while.php', 'Цикл while (while.php)'],
        ['lab2/table.php', 'Таблица умножения (table.php)'],
        ['lab2/gettable.php', 'Функция getTable() (gettable.php)'],
        ['lab2/menu.php', 'Меню (menu.php)'],
        ['lab2/getmenu.php', 'Функция getMenu() (getmenu.php)'],
        ['lab2/functions.php', 'Функции (functions.php)'],
    ],
    'Лабораторная работа №3' => [
        ['lab3/constants.php', 'Константы PHP (constants.php)'],
        ['lab3/date.php', 'Дата и время (date.php)'],
        ['lab3/functions.php', 'Функции PHP (functions.php)'],
        ['lab3/strings.php', 'Строки (strings.php)'],
        ['lab3/site/index.php', 'Сайт — главная (site/index.php)'],
    ],
    'Лабораторная работа №4' => [
        ['lab4/index.php', 'Сайт с роутингом (index.php)'],
        ['lab4/index.php?id=about', 'О сайте'],
        ['lab4/index.php?id=contact', 'Обратная связь'],
        ['lab4/index.php?id=table', 'Таблица умножения'],
        ['lab4/index.php?id=calc', 'Калькулятор'],
        ['lab4/calculator.php', 'Автономный калькулятор (calculator.php)'],
    ],
    'Лабораторная работа №5' => [
        ['lab5/file.php', 'Гостевая книга на файле (file.php)'],
        ['lab5/upload.php', 'Загрузка JPEG (upload.php)'],
        ['lab5/upload/index.php', 'Галерея изображений (upload/index.php)'],
    ],
    'Лабораторная работа №6' => [
        ['lab6/cookie.php', 'Cookie — последний визит (cookie.php)'],
        ['lab6/session/page1.php', 'Сессии — страница 1 (page1.php)'],
        ['lab6/session/page2.php', 'Сессии — страница 2 (page2.php)'],
        ['lab6/session/page3.php', 'Сессии — страница 3 (page3.php)'],
    ],
    'Лабораторная работа №7' => [
        ['lab7/users.php', 'ООП: классы User и SuperUser (users.php)'],
    ],
    'Лабораторная работа №8' => [
        ['lab8/gbook.php', 'Гостевая книга на MySQL (gbook.php)'],
    ],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторные работы по веб-программированию</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            max-width: 820px;
            margin: 32px auto;
            padding: 0 16px;
            line-height: 1.5;
            color: #1f2937;
            background: #f9fafb;
        }
        h1 {
            margin-bottom: 24px;
            font-size: 1.75rem;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 16px;
        }
        .card h2 {
            margin: 0 0 10px;
            font-size: 1.1rem;
        }
        ul {
            margin: 0;
            padding-left: 20px;
        }
        li {
            margin: 4px 0;
        }
        a {
            color: #1d4ed8;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Лабораторные работы по веб-программированию</h1>
    <?php foreach ($labs as $title => $items): ?>
        <section class="card">
            <h2><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h2>
            <ul>
                <?php foreach ($items as [$href, $label]): ?>
                    <li>
                        <a href="<?= htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                            <?= htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endforeach; ?>
</body>
</html>
