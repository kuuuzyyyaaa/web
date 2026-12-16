<?php
declare(strict_types=1);

const MAX_UPLOAD_SIZE = 10485760;

$file = null;
$mime = false;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_FILES['fupload'] ?? [];

    if (isset($data['error']) && is_int($data['error'])) {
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

            if ($mime === 'image/jpeg') {
                $hash = hash_file('sha256', $file['tmp_name']);

                if ($hash !== false && @move_uploaded_file($file['tmp_name'], __DIR__ . '/upload/' . $hash . '.jpg')) {
                    $message = 'Изображение загружено.';
                } else {
                    $message = 'Не удалось сохранить изображение.';
                }
            } else {
                $message = 'Можно загружать только изображения JPEG.';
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
            <dd><?= htmlspecialchars($file['name']) ?></dd>
            <dt>Размер</dt>
            <dd><?= $file['size'] ?> байт</dd>
            <dt>Имя временного файла</dt>
            <dd><?= htmlspecialchars($file['tmp_name']) ?></dd>
            <dt>Тип файла (MIME)</dt>
            <dd><?= htmlspecialchars($mime === false ? 'Не определён' : $mime) ?></dd>
            <dt>Код ошибки</dt>
            <dd><?= $file['error'] ?></dd>
        </dl>
    <?php endif; ?>

    <?php if ($message !== ''): ?>
        <p role="status"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form enctype="multipart/form-data" method="post">
        <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_UPLOAD_SIZE ?>">
        <label for="fupload">Изображение JPEG до 10 МБ:</label>
        <input id="fupload" type="file" name="fupload" accept="image/jpeg" required>
        <button type="submit">Загрузить</button>
    </form>

    <p><a href="upload/index.php">Галерея изображений</a></p>
</body>
</html>
