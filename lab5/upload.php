<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Загрузка файла на сервер</title>
</head>
<body>
    <div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
            $file = $_FILES['fupload'];

            $mimeType = 'Не определён';

            if ($file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) {
                $mimeType = mime_content_type($file['tmp_name']) ?: 'Не определён';
            }

            echo '<p>Имя файла: ' . htmlspecialchars($file['name']) . '</p>';
            echo '<p>Размер: ' . (int)$file['size'] . ' байт</p>';
            echo '<p>Временное имя: ' . htmlspecialchars($file['tmp_name']) . '</p>';
            echo '<p>Тип: ' . htmlspecialchars($mimeType) . '</p>';
            echo '<p>Код ошибки: ' . (int)$file['error'] . '</p>';

            if ($file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) {
                if ($mimeType === 'image/jpeg') {
                    $hash = hash_file('sha256', $file['tmp_name']);

                    if ($hash !== false) {
                        $destination = __DIR__ . '/upload/' . $hash . '.jpg';

                        if (move_uploaded_file($file['tmp_name'], $destination)) {
                            echo '<p>Файл успешно загружен!</p>';
                        } else {
                            echo '<p>Не удалось сохранить файл.</p>';
                        }
                    }
                } else {
                    echo '<p>Разрешена загрузка только JPEG-изображений.</p>';
                }
            } else {
                echo '<p>Ошибка загрузки файла.</p>';
            }
        }
        ?>
    </div>

    <form enctype="multipart/form-data"
          action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
        <p>
            <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
            <input type="file" name="fupload"><br>
            <button type="submit">Загрузить</button>
        </p>
    </form>
</body>
</html>