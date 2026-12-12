<?php
declare(strict_types=1);

/**
 * Создаёт таблицу умножения.
 *
 * @param int $cols Количество столбцов
 * @param int $rows Количество строк
 * @param string $color Цвет заголовочных ячеек
 * @return int Количество вызовов функции
 */
function drawTable(int $cols = 10, int $rows = 10, string $color = 'yellow'): int
{
    static $count = 0;
    $count++;

    echo '<table>';

    for ($i = 1; $i <= $rows; $i++) {
        echo '<tr>';

        for ($j = 1; $j <= $cols; $j++) {
            if ($i === 1 || $j === 1) {
                echo '<th style="background-color: ' . htmlspecialchars($color) . ';">' . ($i * $j) . '</th>';
            } else {
                echo '<td>' . ($i * $j) . '</td>';
            }
        }

        echo '</tr>';
    }

    echo '</table><br>';

    return $count;
}

/**
 * Отрисовывает навигационное меню.
 *
 * @param array $menu Массив пунктов меню
 * @param bool $vertical Способ отображения меню
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void
{
    $class = $vertical ? 'menu' : 'menu horizontal';

    echo '<ul class="' . $class . '">';

    foreach ($menu as $item) {
        echo '<li><a href="' . htmlspecialchars($item['href']) . '">' . htmlspecialchars($item['link']) . '</a></li>';
    }

    echo '</ul>';
}