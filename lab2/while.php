<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Цикл while</title>
</head>
<body>
    <h1>Цикл while</h1>
    <?php
    $var = 'ПРИВЕТ';

    $letters = mb_str_split($var);
    $length = count($letters);
    $i = 0;

    while ($i < $length) {
        echo $letters[$i], '<br>';
        $i++;
    }
    ?>
</body>
</html>
