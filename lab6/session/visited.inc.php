<?php
declare(strict_types=1);

$pages = $_SESSION['pages'] ?? [];
?>
<h2>Список посещённых страниц</h2>
<ol>
    <?php foreach ($pages as $page): ?>
        <li><?= htmlspecialchars($page) ?></li>
    <?php endforeach; ?>
</ol>
