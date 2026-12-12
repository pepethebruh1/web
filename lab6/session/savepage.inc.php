<?php
declare(strict_types=1);

if (!isset($_SESSION['visited_pages'])) {
    $_SESSION['visited_pages'] = [];
}

$_SESSION['visited_pages'][] = $_SERVER['PHP_SELF'];
?>