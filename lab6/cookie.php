<?php
declare(strict_types=1);

$count = filter_var($_COOKIE['visits'] ?? '', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => PHP_INT_MAX - 1],
]);
$lastVisit = $_COOKIE['last_visit'] ?? '';
if (is_string($lastVisit)) {
    $lastVisit = htmlspecialchars(trim($lastVisit), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
} else {
    $lastVisit = '';
}

if ($count === false || $lastVisit === '') {
    $count = 0;
}
$count++;

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

// Сохраняем текущий визит для следующего запроса
$now = time();
$cookieOptions = [
    'expires' => $now + 86400,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
];
setcookie('visits', (string) $count, $cookieOptions);
setcookie('last_visit', date('d-m-Y H:i:s', $now), $cookieOptions);

$lastDigit = $count % 10;
$lastTwoDigits = $count % 100;
$times = 'раз';
if ($lastDigit >= 2 && $lastDigit <= 4 && ($lastTwoDigits < 12 || $lastTwoDigits > 14)) {
    $times = 'раза';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Последний визит</title>
</head>
<body>
    <h1>Последний визит</h1>

    <?php if ($count === 1): ?>
        <h2>Добро пожаловать!</h2>
    <?php else: ?>
        <p>Вы зашли на страницу <?= $count ?> <?= $times ?></p>
        <p>Последнее посещение: <?= $lastVisit ?></p>
    <?php endif; ?>
</body>
</html>
