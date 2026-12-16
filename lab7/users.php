<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

/**
 * Автоматически загружает классы.
 *
 * @param string $class Имя класса
 * @return void
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\Classes\\';
    $baseDir = __DIR__ . '/src/Classes/';

    if (str_starts_with($class, $prefix)) {
        $className = substr($class, strlen($prefix));
        $file = $baseDir . $className . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }
});

$user1 = new User('Иван', 'ivan', '12345');
$user2 = new User('Пётр', 'petr', '67890');
$user3 = new User('Анна', 'anna', 'qwerty');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Егорика', 'admin', '123456', 'Администратор');

$user->showInfo();