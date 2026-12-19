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
$rawId = $_GET['id'] ?? '';
$id = is_string($rawId) ? strtolower(strip_tags(trim($rawId))) : '';
$isNotFound = false;

switch ($id) {
    case '':
        break;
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
    default:
        http_response_code(404);
        $title = 'Страница не найдена';
        $header = 'Ошибка 404';
        $isNotFound = true;
        break;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <!-- Верхняя часть страницы -->
    <?php require __DIR__ . '/inc/top.inc.php'; ?>
  </header>
  <section>
    <h1><?= htmlspecialchars($header, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
    <!-- Область основного контента -->
    <?php
    if ($isNotFound) {
        echo '<p>Запрошенный раздел не найден. Перейдите на <a href="index.php">главную страницу</a>.</p>';
    } else {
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
