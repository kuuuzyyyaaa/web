<?php
declare(strict_types=1);

use App\Classes\SuperUser;
use App\Classes\User;

spl_autoload_register(
    /**
     * Подключает файл класса из пространства имён App\Classes.
     * @param string $class Полное имя класса.
     * @return void
     */
    function (string $class): void {
        $prefix = 'App\\Classes\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }

        $name = substr($class, strlen($prefix));
        $file = __DIR__ . '/src/Classes/' . str_replace('\\', '/', $name) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
);

$user1 = new User('Анна', 'anna', 'demo-pass-1');
$user2 = new User('Иван', 'ivan', 'demo-pass-2');
$user3 = new User('Мария', 'maria', 'demo-pass-3');
$user = new SuperUser('Александр', 'alex', 'demo-pass-4', 'Администратор');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пользователи</title>
</head>
<body>
    <h1>Пользователи</h1>
    <pre><?php
        $user1->showInfo();
        echo PHP_EOL;
        $user2->showInfo();
        echo PHP_EOL;
        $user3->showInfo();
        echo PHP_EOL;
        $user->showInfo();
        echo PHP_EOL;

        // Удаляем объекты здесь, чтобы сообщения деструктора попали в блок вывода.
        unset($user1, $user2, $user3, $user);
    ?></pre>
    <h2>Диаграмма классов</h2>
    <img src="https://www.plantuml.com/plantuml/svg/hP6n3e8m48RtFiM52IAyW770E3aRDnFIj2SIIwzfYmpAkrkK110J5s_hVxdllajpvxdrJQsOuUBAIuHeQynffxXpw2AuCmWb-YSS7TeXw6kbUOsm1kTjfSinLbHMUfbd9Z1QilBBI548qY5iX8zdr1Jcj1GMb6J4k0krUtscE0dT6rLoka7YiE0zqB79POV6eFqypvB2FxkcC8F-L1yaNsQRHvQDegnZEMePFku9" alt="Диаграмма классов User и SuperUser" style="max-width: 100%; height: auto;">

</body>
</html>
