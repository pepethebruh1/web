<?php
declare(strict_types=1);

$visits = 0;

if (isset($_COOKIE['visits'])) {
    $visits = (int) $_COOKIE['visits'];
}

$visits++;

$lastVisit = '';

if (isset($_COOKIE['last_visit'])) {
    $lastVisit = htmlspecialchars(trim((string) $_COOKIE['last_visit']), ENT_QUOTES, 'UTF-8');
}

setcookie('visits', (string) $visits, time() + 86400);
setcookie('last_visit', date('d-m-Y H:i:s'), time() + 86400);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Последний визит</title>
</head>
<body>

<h1>Последний визит</h1>

<?php
if ($visits === 1) {
    echo 'Добро пожаловать!';
} else {
    echo 'Вы зашли на страницу ' . $visits . ' раз<br>';
    echo 'Последнее посещение: ' . $lastVisit;
}
?>

</body>
</html>