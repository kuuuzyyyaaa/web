<?php
declare(strict_types=1);

const ALLOWED_IMAGE_MIMES = [
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp',
];

$files = scandir(__DIR__);
$images = [];

if ($files !== false) {
    foreach ($files as $file) {
        $path = __DIR__ . '/' . $file;
        if (!is_file($path) || is_link($path)) {
            continue;
        }

        $mime = mime_content_type($path);
        if ($mime !== false && in_array($mime, ALLOWED_IMAGE_MIMES, true)) {
            $images[] = $file;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея изображений</title>
    <style>
        body {
            max-width: 960px;
            margin: 24px auto;
            padding: 0 16px;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
            gap: 16px;
        }
        .gallery img {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: contain;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: #f5f5f5;
        }
    </style>
</head>
<body>
    <h1>Галерея изображений</h1>
    <p><a href="../upload.php">Загрузить изображение</a></p>

    <?php if ($files === false): ?>
        <p>Не удалось прочитать каталог изображений.</p>
    <?php elseif ($images === []): ?>
        <p>В галерее пока нет изображений.</p>
    <?php else: ?>
        <div class="gallery">
            <?php foreach ($images as $file): ?>
                <img src="<?= rawurlencode($file) ?>" alt="<?= htmlspecialchars($file, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" loading="lazy">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>
