<?php
declare(strict_types=1);

const GUESTBOOK_FILE = __DIR__ . '/db/guests.txt';

/**
 * Подготавливает имя или фамилию для записи в одну строку.
 * @param string $value Значение поля формы.
 * @return string Отфильтрованное и экранированное значение.
 */
function cleanGuestName(string $value): string
{
    $value = strip_tags($value);
    $value = str_replace(["\r\n", "\r", "\n"], ' ', $value);
    return htmlspecialchars(trim($value));
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = $_POST['fname'] ?? '';
    $lname = $_POST['lname'] ?? '';

    if (!is_string($fname) || !is_string($lname)) {
        $error = 'Введите имя и фамилию.';
    } else {
        $fname = cleanGuestName($fname);
        $lname = cleanGuestName($lname);

        if ($fname === '' || $lname === '') {
            $error = 'Введите имя и фамилию.';
        } else {
            $line = $fname . ' ' . $lname . PHP_EOL;
            $written = @file_put_contents(GUESTBOOK_FILE, $line, FILE_APPEND | LOCK_EX);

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
        <p role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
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
        $lines = @file(GUESTBOOK_FILE, FILE_IGNORE_NEW_LINES);
        $size = @filesize(GUESTBOOK_FILE);
        ?>
        <?php if ($lines !== false && $size !== false): ?>
            <ol>
                <?php foreach ($lines as $line): ?>
                    <li><?= $line ?></li>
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
