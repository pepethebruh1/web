<?php
declare(strict_types=1);

if (isset($_SESSION['visited_pages']) && is_array($_SESSION['visited_pages'])) {
    echo '<h2>Список посещённых страниц</h2>';
    echo '<ol>';

    foreach ($_SESSION['visited_pages'] as $page) {
        echo '<li>' . htmlspecialchars(basename($page), ENT_QUOTES, 'UTF-8') . '</li>';
    }

    echo '</ol>';
}
?>