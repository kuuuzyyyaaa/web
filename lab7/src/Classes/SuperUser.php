<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Хранит данные пользователя с дополнительной ролью.
 */
class SuperUser extends User
{
    /**
     * Создаёт пользователя с ролью.
     * @param string $name Имя пользователя.
     * @param string $login Логин пользователя.
     * @param string $password Пароль пользователя.
     * @param string $role Роль пользователя.
     */
    public function __construct(string $name, string $login, string $password, public string $role)
    {
        parent::__construct($name, $login, $password);
    }

    /**
     * Выводит имя, логин и роль пользователя.
     * @return void
     */
    public function showInfo(): void
    {
        parent::showInfo();
        echo 'Роль: ', htmlspecialchars($this->role), PHP_EOL;
    }
}
