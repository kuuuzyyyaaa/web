<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Хранит базовые данные пользователя.
 */
class User
{
    public string $name;
    public string $login;
    private string $password;

    /**
     * Создаёт пользователя с именем, логином и паролем.
     * @param string $name Имя пользователя.
     * @param string $login Логин пользователя.
     * @param string $password Пароль пользователя.
     */
    public function __construct(string $name, string $login, string $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;
    }

    /**
     * Выводит имя и логин пользователя.
     * @return void
     */
    public function showInfo(): void
    {
        echo 'Имя: ', htmlspecialchars($this->name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), PHP_EOL;
        echo 'Логин: ', htmlspecialchars($this->login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), PHP_EOL;
    }

    /**
     * Сообщает об удалении объекта пользователя.
     */
    public function __destruct()
    {
        echo 'Пользователь ', htmlspecialchars($this->login, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), ' удалён.', PHP_EOL;
    }
}
