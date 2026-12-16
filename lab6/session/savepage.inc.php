<?php
declare(strict_types=1);

if (!isset($_SESSION['pages'])) {
    $_SESSION['pages'] = [];
}

// SCRIPT_NAME содержит путь к скрипту без параметров запроса.
$_SESSION['pages'][] = $_SERVER['SCRIPT_NAME'];
