<?php
declare(strict_types=1);

$files = scandir(__DIR__);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея изображений</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }

        .gallery img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<h1>Галерея изображений</h1>

<div class="gallery">
    <?php
    if ($files !== false) {
        foreach ($files as $file) {
            $path = __DIR__ . DIRECTORY_SEPARATOR . $file;

            if (!is_file($path) || @getimagesize($path) === false) {
                continue;
            }

            echo '<img src="' . htmlspecialchars(rawurlencode($file), ENT_QUOTES, 'UTF-8') . '" alt="Изображение">';
        }
    }
    ?>
</div>

</body>
</html>