<?php
declare(strict_types=1);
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
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Таблица умножения</title>
	<style>
		table {
			border: 2px solid black;
			border-collapse: collapse;
		}

		th,
		td {
			padding: 10px;
			border: 1px solid black;
		}

		th {
			background-color: yellow;
		}
	</style>
</head>
<body> 
	<h1>Таблица умножения</h1>
	<?php
	getTable();
	getTable(4);
    getTable(3, 7, 'yellow');
	$a = getTable(6, 3);
	echo "Переменная count: {$a}";
	?> 
</body>
</html>
