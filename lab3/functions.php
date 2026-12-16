<?php
declare(strict_types=1);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Загруженные модули</title>
</head>
<body>
    <h1>Загруженные модули</h1>

    <?php
    $total = 0;

    foreach (get_loaded_extensions() as $extension) {
        echo '<h2>' . htmlspecialchars($extension) . '</h2>';

        $functions = get_extension_funcs($extension);

        if ($functions !== false) {
            echo '<pre>';
            print_r($functions);
            echo '</pre>';

            $total += count($functions);
        }
    }

    echo '<h2>Всего функций: ' . $total . '</h2>';
    ?>
</body>
</html>