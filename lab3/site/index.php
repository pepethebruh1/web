<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/lib.inc.php';
require_once __DIR__ . '/inc/data.inc.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Сайт нашей школы</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <!-- Верхняя часть страницы -->
    <?php require __DIR__ . '/inc/top.inc.php'; ?>
    <!-- Верхняя часть страницы -->
  </header>

  <section>
    <!-- Заголовок -->
    <h1>Добро пожаловать на наш сайт!</h1>
    <!-- Заголовок -->

    <!-- Область основного контента -->
    <?php require __DIR__ . '/inc/index.inc.php'; ?>
    <!-- Область основного контента -->
  </section>

  <nav>
    <!-- Навигация -->
    <!-- Меню -->
    <?php require __DIR__ . '/inc/menu.inc.php'; ?>
    <!-- Меню -->
    <!-- Навигация -->
  </nav>

  <footer>
    <!-- Нижняя часть страницы -->
    <?php require __DIR__ . '/inc/bottom.inc.php'; ?>
    <!-- Нижняя часть страницы -->
  </footer>
</body>
</html>