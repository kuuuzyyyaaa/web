<?php
declare(strict_types=1);

$now = time();
$today = getdate($now);
$hour = $today['hours'];

$birthMonth = 5;
$birthDay = 20;
$birthday = mktime(0, 0, 0, $birthMonth, $birthDay, $today['year']);
if ($birthday < $now) {
    $birthday = mktime(0, 0, 0, $birthMonth, $birthDay, $today['year'] + 1);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Использование функций даты и времени</title>
</head>
<body>
    <h1>Использование функций даты и времени</h1>
    <?php
    if ($hour >= 0 && $hour < 6) {
        $welcome = 'Доброй ночи';
    } elseif ($hour >= 6 && $hour < 12) {
        $welcome = 'Доброе утро';
    } elseif ($hour >= 12 && $hour < 18) {
        $welcome = 'Добрый день';
    } elseif ($hour >= 18 && $hour < 23) {
        $welcome = 'Добрый вечер';
    } else {
        $welcome = 'Доброй ночи';
    }

    $date = false;
    if (class_exists('IntlDateFormatter')) {
        $formatter = datefmt_create(
            'ru_RU',
            IntlDateFormatter::NONE,
            IntlDateFormatter::NONE,
            date_default_timezone_get(),
            IntlDateFormatter::GREGORIAN,
            "'Сегодня' d MMMM y 'года', EEEE HH:mm:ss"
        );
        if ($formatter !== false && $formatter !== null) {
            $date = datefmt_format($formatter, $now);
        }
    }
    if ($date === false) {
        $date = 'Сегодня ' . date('d.m.Y H:i:s', $now);
    }

    $left = $birthday - $now;
    $days = intdiv($left, 86400);
    $hours = intdiv($left % 86400, 3600);
    $minutes = intdiv($left % 3600, 60);
    $seconds = $left % 60;
    ?>
    <p><?= htmlspecialchars($welcome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p><?= htmlspecialchars($date, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <p>До моего дня рождения осталось</p>
    <p><?= $days ?> дн. <?= $hours ?> ч. <?= $minutes ?> мин. <?= $seconds ?> сек.</p>
</body>
</html>
