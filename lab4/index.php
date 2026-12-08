<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require __DIR__ . '/inc/data.inc.php';

$today = getdate();
$hour = $today['hours'];

if ($hour < 6) {
    $welcome = 'Доброй ночи';
} elseif ($hour < 12) {
    $welcome = 'Доброе утро';
} elseif ($hour < 18) {
    $welcome = 'Добрый день';
} elseif ($hour < 23) {
    $welcome = 'Добрый вечер';
} else {
    $welcome = 'Доброй ночи';
}

$title = 'Сайт нашей школы';
$header = "$welcome, Гость!";
$id = $_GET['id'] ?? '';
$id = is_string($id) ? strtolower(strip_tags(trim($id))) : '';

switch ($id) {
    case 'about':
        $title = 'О сайте';
        $header = 'О нашем сайте';
        break;
    case 'contact':
        $title = 'Контакты';
        $header = 'Обратная связь';
        break;
    case 'table':
        $title = 'Таблица умножения';
        $header = 'Таблица умножения';
        break;
    case 'calc':
        $title = 'Он-лайн калькулятор';
        $header = 'Калькулятор';
        break;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <!-- Верхняя часть страницы -->
    <?php require __DIR__ . '/inc/top.inc.php'; ?>
  </header>
  <section>
    <h1><?= $header ?></h1>
    <!-- Область основного контента -->
    <?php
    switch ($id) {
        case 'about':
            include __DIR__ . '/about.php';
            break;
        case 'contact':
            include __DIR__ . '/contact.php';
            break;
        case 'table':
            include __DIR__ . '/table.php';
            break;
        case 'calc':
            include __DIR__ . '/calc.php';
            break;
        default:
            include __DIR__ . '/inc/index.inc.php';
    }
    ?>
  </section>
  <nav>
    <?php require __DIR__ . '/inc/menu.inc.php'; ?>
  </nav>
  <footer>
    <!-- Нижняя часть страницы -->
    <?php require __DIR__ . '/inc/bottom.inc.php'; ?>
  </footer>
</body>
</html>
