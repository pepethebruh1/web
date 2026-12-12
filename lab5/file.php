<?php
declare(strict_types=1);

const FILE_NAME = __DIR__ . '/db/guestbook.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fname'], $_POST['lname'])) {
    $fname = htmlspecialchars(strip_tags(trim((string) $_POST['fname'])), ENT_QUOTES, 'UTF-8');
    $lname = htmlspecialchars(strip_tags(trim((string) $_POST['lname'])), ENT_QUOTES, 'UTF-8');

    $fname = str_replace(["\r", "\n"], ' ', $fname);
    $lname = str_replace(["\r", "\n"], ' ', $lname);

    if ($fname !== '' && $lname !== '') {
        $data = $fname . ' ' . $lname . PHP_EOL;

        $file = fopen(FILE_NAME, 'a');

        if ($file !== false) {
            fwrite($file, $data);
            fclose($file);
        }
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Работа с файлами</title>
</head>
<body>

<h1>Заполните форму</h1>

<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">

    Имя: <input type="text" name="fname" required><br>
    Фамилия: <input type="text" name="lname" required><br>

    <br>

    <input type="submit" value="Отправить!">

</form>

<?php
if (file_exists(FILE_NAME)) {
    $users = file(FILE_NAME, FILE_IGNORE_NEW_LINES);

    if ($users !== false) {
        foreach ($users as $i => $user) {
            echo ($i + 1) . ' ' . $user . '<br>';
        }
    }

    echo '<p>Размер файла: ' . filesize(FILE_NAME) . ' байт</p>';
}
?>

</body>
</html>