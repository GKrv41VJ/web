<?php

declare(strict_types=1);

namespace App\Classes;

class SuperUser extends User
{
    public string $role;

    /**
     * Инициализирует новый экземпляр суперпользователя.
     *
     * @param string $name Имя пользователя.
     * @param string $login Логин пользователя.
     * @param string $password Пароль пользователя.
     * @param string $role Роль пользователя.
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    /**
     * Выводит информацию о суперпользователе, включая его роль.
     *
     * @return void
     */
    public function showInfo(): void
    {
        parent::showInfo();
        echo "<p>Роль: {$this->role}</p>";
    }
}
