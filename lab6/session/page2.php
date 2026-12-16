<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/savepage.inc.php';
?>
<!doctype html>

<html lang="ru">
<head>
	<meta charset="utf-8">
	<title>Страница 2</title>
</head>
<body>

<h1>Страница 2</h1>

<?php
require __DIR__ . '/menu.inc.php';
require __DIR__ . '/visited.inc.php';
?>

</body>
</html>
