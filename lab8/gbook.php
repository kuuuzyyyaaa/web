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

/**
 * Читает текстовое поле формы и убирает пробелы по краям.
 * @param array $data Данные формы.
 * @param string $key Имя поля.
 * @return string Текст поля или пустая строка.
 */
function readField(array $data, string $key): string
{
    $value = $data[$key] ?? '';

    if (!is_string($value)) {
        return '';
    }

    return trim($value);
}

/**
 * Экранирует текст из базы для безопасного вывода в HTML.
 * @param string $text Исходный текст.
 * @return string Текст с экранированными HTML-символами.
 */
function showText(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Проверяет CSRF-токен из POST-запроса.
 * @param string $expected Токен из сессии.
 * @return bool Результат проверки.
 */
function verifyCsrf(string $expected): bool
{
    $provided = $_POST['csrf_token'] ?? '';
    return is_string($provided) && hash_equals($expected, $provided);
}

$error = '';
$rows = null;
$name = '';
$email = '';
$msg = '';
$config = __DIR__ . '/config.php';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (!is_file($config)) {
    $error = 'Скопируйте config-sample.php в config.php и укажите данные MySQL.';
} elseif (!extension_loaded('mysqli')) {
    $error = 'В настройках PHP нужно включить расширение mysqli.';
} else {
    require_once $config;

    if (DB_USER === '') {
        $error = 'Укажите имя пользователя MySQL в файле config.php.';
    } else {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $db = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
            mysqli_set_charset($db, DB_CHARSET);

            if ($method === 'POST') {
                if (!verifyCsrf($csrfToken)) {
                    $error = 'Недействительный токен безопасности. Обновите страницу и повторите попытку.';
                } elseif (isset($_POST['delete_id'])) {
                    $id = readField($_POST, 'delete_id');

                    if (preg_match('/\A[1-9][0-9]{0,19}\z/', $id) !== 1
                        || (strlen($id) === 20 && strcmp($id, '18446744073709551615') > 0)) {
                        $error = 'Некорректный номер записи.';
                    } else {
                        $stmt = mysqli_prepare($db, 'DELETE FROM msgs WHERE id = ?');
                        mysqli_stmt_bind_param($stmt, 's', $id);
                        mysqli_stmt_execute($stmt);
                        mysqli_stmt_close($stmt);
                        mysqli_close($db);

                        header('Location: gbook.php', true, 303);
                        exit;
                    }
                } else {
                    $name = readField($_POST, 'name');
                    $email = readField($_POST, 'email');
                    $msg = readField($_POST, 'msg');

                    if ($name === '' || $msg === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                        $error = 'Введите имя, действительный адрес E-mail и любое сообщение.';
                    } elseif (preg_match('/\A.{1,100}\z/us', $name) !== 1 || strlen($email) > 100) {
                        $error = 'Имя или E-mail слишком длинные. Сократите их и попробуйте снова.';
                    } elseif (strlen($msg) > 65535) {
                        $error = 'Сообщение слишком длинное. Сократите его и попробуйте снова.';
                    } else {
                        $stmt = mysqli_prepare($db, 'INSERT INTO msgs (name, email, msg) VALUES (?, ?, ?)');
                        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $msg);
                        mysqli_stmt_execute($stmt);
                        mysqli_stmt_close($stmt);
                        mysqli_close($db);

                        header('Location: gbook.php', true, 303);
                        exit;
                    }
                }
            }

            $result = mysqli_query($db, 'SELECT id, name, email, msg FROM msgs ORDER BY id DESC');
            $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
            mysqli_free_result($result);
            mysqli_close($db);
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $error = 'Не удалось выполнить запрос к базе. Проверьте настройки MySQL и наличие таблицы msgs.';
        }
    }
}

if ($rows === null) {
    http_response_code(503);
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
        <p role="alert"><?= showText($error) ?></p>
    <?php endif; ?>

    <?php if ($rows !== null): ?>
        <form action="gbook.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= showText($csrfToken) ?>">
            <label for="name">Ваше имя</label><br>
            <input id="name" type="text" name="name" maxlength="100" value="<?= showText($name) ?>" required><br>
            <label for="email">Ваш E-mail</label><br>
            <input id="email" type="email" name="email" maxlength="100" value="<?= showText($email) ?>" required><br>
            <label for="msg">Сообщение</label><br>
            <textarea id="msg" name="msg" cols="50" rows="5" required><?= showText($msg) ?></textarea><br>
            <br>
            <input type="submit" value="Добавить!">
        </form>

        <p>Записей в гостевой книге: <?= count($rows) ?></p>

        <?php foreach ($rows as $row): ?>
            <hr>
            <p><strong><?= showText((string) ($row['name'] ?? '')) ?></strong> (<?= showText((string) ($row['email'] ?? '')) ?>)</p>
            <p><?= nl2br(showText((string) ($row['msg'] ?? ''))) ?></p>
            <form action="gbook.php" method="post" onsubmit="return confirm('Удалить эту запись?');">
                <input type="hidden" name="csrf_token" value="<?= showText($csrfToken) ?>">
                <input type="hidden" name="delete_id" value="<?= showText((string) $row['id']) ?>">
                <button type="submit">Удалить</button>
            </form>
        <?php endforeach; ?>
    <?php endif; ?>
    <h2>ER-диаграмма БД</h2>
    <img src="https://www.plantuml.com/plantuml/svg/SoWkIImgAStDuIh9BCb9LN0DqhsmvSAE2nikRBxO02Jt0E46XGiJBqnHkB3vmhwBZHURBcoziEd2lWix5Ixikh0Ng7JpXHqA6Zc9IHQQN5ofUK1ZAXMKSelJYvKK4eiLG0o5QYu51Iq5BQtC52qj1Ii5JxyGXL2_O4ztFrSN1HkR06yT1SVG4FzuJp_d85TVLxyGEpkW1brTiAwynDnKe9umno1d3ySW3KC30qsmU6fkOcOEDWcWZK3X4DU84AvQBeVKl1IWvm00" alt="ER-диаграмма БД гостевой книги" style="max-width: 100%; height: auto;">

</body>
</html>
