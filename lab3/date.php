<?php
declare(strict_types=1);

$now = time();

$birthdayDay = 8;
$birthdayMonth = 1;

$year = (int)date('Y', $now);
$birthday = mktime(0, 0, 0, $birthdayMonth, $birthdayDay, $year);

if ($birthday <= $now) {
    $birthday = mktime(0, 0, 0, $birthdayMonth, $birthdayDay, $year + 1);
}

$hour = getdate($now)['hours'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Использование функций даты и времени</title>
</head>
<body>
    <h1>Использование функций даты и времени</h1>

    <?php
    if ($hour >= 0 && $hour < 6) {
        $welcome = 'Доброй ночи';
    } elseif ($hour >= 6 && $hour < 12) {
        $welcome = 'Доброе утро';
    } elseif ($hour >= 12 && $hour < 18) {
        $welcome = 'Добрый день';
    } elseif ($hour >= 18 && $hour <= 23) {
        $welcome = 'Добрый вечер';
    } else {
        $welcome = 'Доброй ночи';
    }

    echo $welcome . '<br>';

    setlocale(LC_ALL, 'ru_RU.UTF-8', 'Russian_Russia.1251');

    $formatter = datefmt_create(
        'ru_RU',
        IntlDateFormatter::NONE,
        IntlDateFormatter::NONE,
        date_default_timezone_get(),
        IntlDateFormatter::GREGORIAN,
        "'Сегодня' d MMMM yyyy 'года,' EEEE HH:mm:ss"
    );

    echo datefmt_format($formatter, $now) . '<br>';

    $timeLeft = $birthday - $now;

    $days = intdiv($timeLeft, 86400);
    $hours = intdiv($timeLeft % 86400, 3600);
    $minutes = intdiv($timeLeft % 3600, 60);
    $seconds = $timeLeft % 60;

    echo 'До моего дня рождения осталось:<br>';
    echo "$days дней, $hours часов, $minutes минут, $seconds секунд";
    ?>
</body>
</html>