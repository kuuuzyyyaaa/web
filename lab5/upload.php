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

const MAX_UPLOAD_SIZE = 10485760;
const UPLOAD_DIR = __DIR__ . '/upload';

$file = null;
$mime = false;
$message = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $provided = $_POST['csrf_token'] ?? '';
    $data = $_FILES['fupload'] ?? [];

    if (!is_string($provided) || !hash_equals($csrfToken, $provided)) {
        $message = 'Недействительный токен безопасности. Обновите страницу и повторите попытку.';
    } elseif (isset($data['error']) && is_int($data['error'])) {
        $file = $data;

        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            $message = 'Выберите файл.';
        } elseif ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            $message = 'Размер файла превышает допустимый.';
        } elseif ($file['error'] !== UPLOAD_ERR_OK) {
            $message = 'Не удалось загрузить файл.';
        } elseif ($file['size'] > MAX_UPLOAD_SIZE) {
            $message = 'Размер файла превышает допустимый.';
        } else {
            $mime = mime_content_type($file['tmp_name']);
            $imageInfo = ($mime === 'image/jpeg') ? @getimagesize($file['tmp_name']) : false;

            if ($mime === 'image/jpeg' && $imageInfo !== false && $imageInfo[2] === IMAGETYPE_JPEG) {
                if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0755, true) && !is_dir(UPLOAD_DIR)) {
                    $message = 'Не удалось создать каталог для загрузки изображений.';
                } else {
                    $hash = hash_file('sha256', $file['tmp_name']);

                    if ($hash !== false && move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $hash . '.jpg')) {
                        $message = 'Изображение загружено.';
                    } else {
                        $message = 'Не удалось сохранить изображение.';
                    }
                }
            } else {
                $message = 'Можно загружать только корректные изображения JPEG.';
            }
        }
    } else {
        $message = 'Файл не получен. Проверьте размер файла и попробуйте снова.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Загрузка файла на сервер</title>
</head>
<body>
    <h1>Загрузка изображения</h1>

    <?php if ($file !== null): ?>
        <dl>
            <dt>Имя файла</dt>
            <dd><?= htmlspecialchars((string) $file['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>
            <dt>Размер</dt>
            <dd><?= (int) $file['size'] ?> байт</dd>
            <dt>Тип файла (MIME)</dt>
            <dd><?= htmlspecialchars($mime === false ? 'Не определён' : $mime, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd>
            <dt>Код ошибки</dt>
            <dd><?= (int) $file['error'] ?></dd>
        </dl>
    <?php endif; ?>

    <?php if ($message !== ''): ?>
        <p role="status"><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    <?php endif; ?>

    <form enctype="multipart/form-data" method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD_SIZE ?>">
        <label for="fupload">Изображение JPEG до 10 МБ:</label>
        <input id="fupload" type="file" name="fupload" accept="image/jpeg" required>
        <button type="submit">Загрузить</button>
    </form>

    <p><a href="upload/index.php">Галерея изображений</a></p>
</body>
</html>
