<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Moscow');

$hour = getdate()['hours'];
if ($hour >= 0 && $hour < 6) {
	$welcome = 'Доброй ночи';
} elseif ($hour >= 6 && $hour < 12) {
	$welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
	$welcome = 'Добрый день';
} elseif ($hour >= 18 && $hour <= 23) {
	$welcome = 'Добрый вечер';
} else {
	$welcome = 'Доброй ночи';
}

/**
 * Рисует таблицу по заданным размерам.
 * @param int $cols Количество столбцов.
 * @param int $rows Количество строк.
 * @param string $color Цвет фона ячеек первой строки и первого столбца.
 * @return int Количество вызовов функции.
 */
function getTable(int $cols = 5, int $rows = 5, string $color = 'red'): int
{
	static $count = 0;
	$count++;
	echo '<table>';
	for ($r = 1; $r <= $rows; $r++) {
		echo '<tr>';
		for ($c = 1; $c <= $cols; $c++) {
			if ($r === 1 || $c === 1) {
				echo "<th style='background-color: {$color};'>" . ($r * $c) . '</th>';
			} else {
				echo '<td>' . ($r * $c) . '</td>';
			}
		}
		echo '</tr>';
	}
	echo '</table><br>';

	return $count;
}


/**
 * Рисует меню на основе переданного массива.
 * @param array $menu Массив меню.
 * @param bool $vertical Вертикальное отображение.
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void
{
	$class = $vertical ? 'menu' : 'menu horizontal';
	echo "<ul class='{$class}'>";
	foreach ($menu as $item) {
		echo "<li><a href='{$item['href']}'>{$item['link']}</a></li>";
	}
	echo '</ul>';
}