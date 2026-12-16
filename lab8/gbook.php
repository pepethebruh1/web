<?php
declare(strict_types=1);

if (!is_file(__DIR__ . '/config.php')) {
    die('Файл lab8/config.php не найден. Создайте его на сервере по образцу config-sample.php и укажите данные подключения к БД.');
}
require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_OFF);

$link = @mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if (!$link) {
    die('Ошибка подключения к базе данных: ' . htmlspecialchars((string) mysqli_connect_error(), ENT_QUOTES, 'UTF-8'));
}

mysqli_set_charset($link, DB_CHARSET);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(htmlspecialchars((string) ($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8'));
    $email = trim(htmlspecialchars((string) ($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8'));
    $msg = trim(htmlspecialchars((string) ($_POST['msg'] ?? ''), ENT_QUOTES, 'UTF-8'));

    if ($name !== '' && $email !== '' && $msg !== '') {
        $nameSql = mysqli_real_escape_string($link, $name);
        $emailSql = mysqli_real_escape_string($link, $email);
        $msgSql = mysqli_real_escape_string($link, $msg);

        $sql = "INSERT INTO msgs (name, email, msg) VALUES ('$nameSql', '$emailSql', '$msgSql')";
        mysqli_query($link, $sql);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['del'])) {
    $id = (int) trim(strip_tags((string) $_GET['del']));
    if ($id > 0) {
        mysqli_query($link, "DELETE FROM msgs WHERE id = $id");
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$sql = 'SELECT id, name, email, msg FROM msgs ORDER BY id DESC';
$result = mysqli_query($link, $sql);
mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гостевая книга</title>
    <style>
        .wrapper { margin: 0 auto; max-width: 960px; padding: 0 10px; }
        .message { margin: 15px 0; padding: 12px; background: #f5f5f5; border-radius: 6px; }
        .message small { color: #666; }
    </style>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="wrapper">
    <h1>Гостевая книга</h1>

    <form action="<?= htmlspecialchars((string) $_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
        Ваше имя:<br>
        <input type="text" name="name" required><br>
        Ваш E-mail:<br>
        <input type="email" name="email" required><br>
        Сообщение:<br>
        <textarea name="msg" cols="50" rows="5" required></textarea><br>
        <br>
        <input type="submit" value="Добавить!">
    </form>

    <?php if ($result !== false): ?>
        <p>Записей в гостевой книге: <?= mysqli_num_rows($result) ?></p>
        <hr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="message">
                <p>
                    <strong><?= $row['name'] ?></strong>
                    &lt;<?= $row['email'] ?>&gt;
                    <small>#<?= (int) $row['id'] ?></small>
                </p>
                <p><?= nl2br($row['msg']) ?></p>
                <p>
                    <a href="?del=<?= (int) $row['id'] ?>"
                       onclick="return confirm('Удалить сообщение?');">Удалить</a>
                </p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Не удалось получить записи из базы данных.</p>
    <?php endif; ?>
</div>
</body>
</html>