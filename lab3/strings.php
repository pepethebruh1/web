<?php
declare(strict_types=1);

$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'иван';
$email = 'ivan@petrov.ru';
$code = '<?=$login?>';

/**
 * Проверяет сложность пароля.
 *
 * @param string $password Пароль для проверки
 * @return bool Результат проверки
 */
function checkPassword(string $password): bool
{
    return strlen($password) >= 8
        && preg_match('/[A-Z]/', $password)
        && preg_match('/[a-z]/', $password)
        && preg_match('/[0-9]/', $password);
}

$login = strtolower(trim($login));
$name = mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($name, 1, null, 'UTF-8');
$passwordResult = checkPassword($password);
$emailResult = filter_var($email, FILTER_VALIDATE_EMAIL);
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
    echo 'Логин: ' . $login . '<br>';
    echo 'Пароль: ' . ($passwordResult ? 'Надёжный' : 'Ненадёжный') . '<br>';
    echo 'Имя: ' . $name . '<br>';
    echo 'Email: ' . ($emailResult ? 'Корректный' : 'Некорректный') . '<br>';
    echo 'Код: ' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8');
    ?>
</body>
</html>