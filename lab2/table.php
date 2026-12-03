<?php
declare(strict_types=1);

$cols = 10;
$rows = 10;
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
	echo '<table>';
	for ($r = 1; $r <= $rows; $r++) {
		echo '<tr>';
		for ($c = 1; $c <= $cols; $c++) {
			if ($r === 1 || $c === 1) {
				echo '<th>' . ($r * $c) . '</th>';
			} else {
				echo '<td>' . ($r * $c) . '</td>';
			}
		}
		echo '</tr>';
	}
	echo '</table>';
	?> 
</body>
</html>
