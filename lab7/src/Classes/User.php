<?php

declare(strict_types=1);

namespace App\Classes;

class User
{
    /**
     * Инициализирует новый экземпляр пользователя.
     *
     * @param string $name Имя пользователя.
     * @param string $login Логин пользователя.
     * @param string $password Пароль пользователя.
     */
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {
    }

    /**
     * Выводит информацию о пользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        echo "<p>Имя: {$this->name}, Логин: {$this->login}, Пароль: {$this->password}</p>";
    }

    /**
     * Выводит сообщение при удалении объекта пользователя.
     */
    public function __destruct()
    {
        echo "<p>Пользователь {$this->login} удален.</p>";
    }
}
