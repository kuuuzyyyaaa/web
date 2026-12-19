<?php
declare(strict_types=1);

const MAX_VISITED_PAGES = 50;

if (!isset($_SESSION['pages']) || !is_array($_SESSION['pages'])) {
    $_SESSION['pages'] = [];
}

// SCRIPT_NAME содержит путь к скрипту без параметров запроса.
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
if (is_string($scriptName) && $scriptName !== '') {
    $_SESSION['pages'][] = $scriptName;
    if (count($_SESSION['pages']) > MAX_VISITED_PAGES) {
        $_SESSION['pages'] = array_slice($_SESSION['pages'], -MAX_VISITED_PAGES);
    }
}
