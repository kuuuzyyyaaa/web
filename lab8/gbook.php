<?php
declare(strict_types=1);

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
 * Подготавливает текст из базы к выводу в HTML.
 * @param string $text Текст из записи гостевой книги.
 * @return string Текст с экранированными HTML-символами.
 */
function showText(string $text): string
{
    // Новые записи уже содержат HTML-сущности, поэтому сначала декодируем их.
    return htmlspecialchars(htmlspecialchars_decode($text));
}

$error = '';
$result = null;
$name = '';
$email = '';
$msg = '';
$config = __DIR__ . '/config.php';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Задание 1. Подключение к базе и добавление сообщения.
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
                $name = readField($_POST, 'name');
                $email = readField($_POST, 'email');
                $msg = readField($_POST, 'msg');

                if ($name === '' || $msg === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                    $error = 'Введите имя, действительный адрес E-mail и любое сообщение.';
                } else {
                    $safeName = htmlspecialchars($name);
                    $safeEmail = htmlspecialchars($email);
                    $safeMsg = htmlspecialchars($msg);

                    // Длины проверяем после экранирования, так как в базу пойдёт этот текст.
                    if (preg_match('/\A.{1,100}\z/us', $safeName) !== 1 || strlen($safeEmail) > 100) {
                        $error = 'Имя или E-mail слишком длинные. Сократите их и попробуйте снова.';
                    } elseif (strlen($safeMsg) > 65535) {
                        $error = 'Сообщение слишком длинное. Сократите его и попробуйте снова.';
                    } else {
                        $sqlName = mysqli_real_escape_string($db, $safeName);
                        $sqlEmail = mysqli_real_escape_string($db, $safeEmail);
                        $sqlMsg = mysqli_real_escape_string($db, $safeMsg);

                        $sql = "INSERT INTO msgs (name, email, msg) VALUES ('$sqlName', '$sqlEmail', '$sqlMsg')";
                        mysqli_query($db, $sql);
                        mysqli_close($db);

                        header('Location: gbook.php', true, 303);
                        exit;
                    }
                }
            }

            // Задание 3. Удаление записи по id, переданному в ссылке.
            if ($method === 'GET' && isset($_GET['del'])) {
                $id = readField($_GET, 'del');

                // SERIAL хранит беззнаковое 64-битное число. Проверяем его как строку.
                if (preg_match('/\A[1-9][0-9]{0,19}\z/', $id) !== 1
                    || (strlen($id) === 20 && strcmp($id, '18446744073709551615') > 0)) {
                    $error = 'Некорректный номер записи.';
                } else {
                    mysqli_query($db, "DELETE FROM msgs WHERE id = $id");
                    mysqli_close($db);

                    header('Location: gbook.php', true, 303);
                    exit;
                }
            }

            // Задание 2. Сначала показываем записи с наибольшим id.
            $result = mysqli_query($db, 'SELECT id, name, email, msg FROM msgs ORDER BY id DESC');
            mysqli_close($db);
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $error = 'Не удалось выполнить запрос к базе. Проверьте настройки MySQL и наличие таблицы msgs.';
        }
    }
}

if ($result === null) {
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
        <p role="alert"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <?php if ($result !== null): ?>
        <form action="gbook.php" method="post">
            <label for="name">Ваше имя</label><br>
            <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required><br>
            <label for="email">Ваш E-mail</label><br>
            <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br>
            <label for="msg">Сообщение</label><br>
            <textarea id="msg" name="msg" cols="50" rows="5" required><?php echo htmlspecialchars($msg); ?></textarea><br>
            <br>
            <input type="submit" value="Добавить!">
        </form>

        <p>Записей в гостевой книге: <?php echo mysqli_num_rows($result); ?></p>

        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <hr>
            <p><strong><?php echo showText($row['name'] ?? ''); ?></strong> (<?php echo showText($row['email'] ?? ''); ?>)</p>
            <p><?php echo nl2br(showText($row['msg'] ?? '')); ?></p>
            <p>
                <a href="gbook.php?del=<?php echo htmlspecialchars((string) $row['id']); ?>"
                    onclick="return confirm('Удалить эту запись?');">Удалить</a>
            </p>
        <?php endwhile; ?>

        <?php mysqli_free_result($result); ?>
    <?php endif; ?>
</body>
</html>
