<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс пользователя.
 */
class User
{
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
        echo '<p>Имя: ' . htmlspecialchars($this->name) .
             ', логин: ' . htmlspecialchars($this->login) . '</p>';
    }

    /**
     * Выводит сообщение об удалении пользователя.
     *
     * @return void
     */
    public function __destruct()
    {
        echo '<p>Пользователь ' . htmlspecialchars($this->login) . ' удален.</p>';
    }
}