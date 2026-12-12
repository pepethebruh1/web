<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс пользователя с дополнительными правами.
 */
class SuperUser extends User
{
    public string $role;

    /**
     * Создаёт суперпользователя.
     *
     * @param string $name Имя пользователя
     * @param string $login Логин пользователя
     * @param string $password Пароль пользователя
     * @param string $role Роль пользователя
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    /**
     * Выводит информацию о суперпользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        parent::showInfo();
        echo '<p>Роль: ' . htmlspecialchars($this->role) . '</p>';
    }
}