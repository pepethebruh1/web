<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require_once __DIR__ . '/inc/data.inc.php';

// Приветствие в зависимости от времени суток
$hour = getdate()['hours'];

if ($hour >= 0 && $hour <= 5) {
    $welcome = 'Доброй ночи';
} elseif ($hour >= 6 && $hour <= 11) {
    $welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour <= 17) {
    $welcome = 'Добрый день';
} else {
    $welcome = 'Добрый вечер';
}

// Инициализация заголовков страницы
$title = 'Сайт нашей школы';
$header = "$welcome, Гость!";
$id = strtolower(strip_tags(trim($_GET['id'] ?? '')));

switch ($id) {
    case 'about':
        $title = 'О сайте';
        $header = 'О нашем сайте';
        break;
    case 'contact':
        $title = 'Контакты';
        $header = 'Обратная связь';
        break;
    case 'table':
        $title = 'Таблица умножения';
        $header = 'Таблица умножения';
        break;
    case 'calc':
        $title = 'Он-лайн калькулятор';
        $header = 'Калькулятор';
        break;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?=$title?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <?php require __DIR__ . '/inc/top.inc.php'; ?>
  </header>

  <section>
    <h1><?=$header?></h1>

    <!-- Область основного контента -->
    <?php
    switch ($id) {
        case 'about':
            include __DIR__ . '/about.php';
            break;
        case 'contact':
            include __DIR__ . '/contact.php';
            break;
        case 'table':
            include __DIR__ . '/table.php';
            break;
        case 'calc':
            include __DIR__ . '/calc.php';
            break;
        default:
            include __DIR__ . '/inc/index.inc.php';
    }
    ?>
  </section>

  <nav>
    <?php require __DIR__ . '/inc/menu.inc.php'; ?>
  </nav>

  <footer>
    <?php require __DIR__ . '/inc/bottom.inc.php'; ?>
  </footer>
</body>
</html>