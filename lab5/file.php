<?php
declare(strict_types=1);

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => $isHttps,
]);
session_start();

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

const GUESTBOOK_DIR = __DIR__ . '/db';
const GUESTBOOK_FILE = GUESTBOOK_DIR . '/guests.txt';

/**
 * Подготавливает имя или фамилию для записи в одну строку.
 * @param string $value Значение поля формы.
 * @return string Очищенное значение (без HTML-экранирования).
 */
function cleanGuestName(string $value): string
{
    $value = strip_tags($value);
    $value = str_replace(["\r\n", "\r", "\n"], ' ', $value);
    return trim($value);
}

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $provided = $_POST['csrf_token'] ?? '';
    $fname = $_POST['fname'] ?? '';
    $lname = $_POST['lname'] ?? '';

    if (!is_string($provided) || !hash_equals($csrfToken, $provided)) {
        $error = 'Недействительный токен безопасности. Обновите страницу и повторите попытку.';
    } elseif (!is_string($fname) || !is_string($lname)) {
        $error = 'Введите имя и фамилию.';
    } else {
        $fname = cleanGuestName($fname);
        $lname = cleanGuestName($lname);

        if ($fname === '' || $lname === '') {
            $error = 'Введите имя и фамилию.';
        } elseif (!is_dir(GUESTBOOK_DIR) && !mkdir(GUESTBOOK_DIR, 0755, true) && !is_dir(GUESTBOOK_DIR)) {
            $error = 'Не удалось создать каталог для хранения записей.';
        } else {
            $line = $fname . ' ' . $lname . PHP_EOL;
            $written = file_put_contents(GUESTBOOK_FILE, $line, FILE_APPEND | LOCK_EX);

            if ($written === strlen($line)) {
                header('Location: file.php', true, 303);
                exit;
            }

            $error = 'Не удалось сохранить запись.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гостевая книга</title>
</head>
<body>
    <h1>Гостевая книга</h1>

    <?php if ($error !== ''): ?>
        <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <label for="fname">Имя:</label>
        <input id="fname" type="text" name="fname" required><br>
        <label for="lname">Фамилия:</label>
        <input id="lname" type="text" name="lname" required><br>
        <br>
        <input type="submit" value="Отправить!">
    </form>

    <h2>Записи</h2>
    <?php if (is_file(GUESTBOOK_FILE)): ?>
        <?php
        $lines = file(GUESTBOOK_FILE, FILE_IGNORE_NEW_LINES);
        $size = filesize(GUESTBOOK_FILE);
        ?>
        <?php if ($lines !== false && $size !== false): ?>
            <ol>
                <?php foreach ($lines as $line): ?>
                    <li><?= htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ol>
            <p>Размер файла: <?= $size ?> байт</p>
        <?php else: ?>
            <p>Не удалось прочитать гостевую книгу.</p>
        <?php endif; ?>
    <?php else: ?>
        <p>Записей пока нет.</p>
    <?php endif; ?>
</body>
</html>
