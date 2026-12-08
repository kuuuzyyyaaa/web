<?php
declare(strict_types=1);

	/*
	ЗАДАНИЕ 1
	- Создайте строковую переменную $login и присвойте ей значение ' User '
	- Создайте строковую переменную $password и присвойте ей значение 'megaP@ssw0rd'
	- Создайте строковую переменную $name и присвойте ей значение 'иван'
	- Создайте строковую переменную $email и присвойте ей значение 'ivan@petrov.ru'
	- Создайте строковую переменную $code и присвойте ей значение '<?=$login?>'
	*/
$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'иван';
$email = 'ivan@petrov.ru';
$code = '<?=$login?>';

/**
 * Проверяет длину пароля, регистр латинских букв и наличие цифры.
 * @param string $password Пароль для проверки.
 * @return bool Соответствует ли пароль требованиям.
 */
function isStrongPassword(string $password): bool
{
    return mb_strlen($password, 'UTF-8') >= 8
        && preg_match('/[A-Z]/', $password) === 1
        && preg_match('/[a-z]/', $password) === 1
        && preg_match('/[0-9]/', $password) === 1;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Использование функций обработки строк</title>
</head>
<body>
    <h1>Использование функций обработки строк</h1>

<?php
	/*
	ЗАДАНИЕ 2
	- Используя строковые функции, удалите пробельные символы в начале и конце переменной $login, а также сделайте все символы строчными (малыми)
	- Проверьте значение переменной $password на сложность: пароль должен содержать минимум одну заглавную латинскую букву, одну строчную и одну цифру, а длина должна быть не меньше 8 символов. Оформите полученный код в виде пользовательской функции.
	- Используя строковые функции, сделайте первый символ значения переменной $name прописной (большой)
	- Используя функцию фильтрации переменных проверьте корректность значения $email
	- Используя строковые функции выведите значение переменной $code в браузер в том же виде как она задана в коде
	*/
$login = strtolower(trim($login));
$strongPassword = isStrongPassword($password);
$firstLetter = mb_substr($name, 0, 1, 'UTF-8');
$name = mb_strtoupper($firstLetter, 'UTF-8') . mb_substr($name, 1, null, 'UTF-8');
$validEmail = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
?>
    <p>Логин: <?= htmlspecialchars($login) ?></p>
    <p><?= $strongPassword ? 'Пароль соответствует требованиям.' : 'Пароль не соответствует требованиям.' ?></p>
    <p>Имя: <?= htmlspecialchars($name) ?></p>
    <p><?= $validEmail ? 'Адрес электронной почты корректен.' : 'Адрес электронной почты некорректен.' ?></p>
    <p>Код: <code><?= htmlspecialchars($code) ?></code></p>
</body>
</html>
