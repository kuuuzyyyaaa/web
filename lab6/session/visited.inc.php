<?php
declare(strict_types=1);

$rawPages = $_SESSION['pages'] ?? [];
$pages = is_array($rawPages) ? array_filter($rawPages, 'is_string') : [];
?>
<h2>Список посещённых страниц</h2>
<ol>
    <?php foreach ($pages as $page): ?>
        <li><?= htmlspecialchars($page, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
    <?php endforeach; ?>
</ol>
