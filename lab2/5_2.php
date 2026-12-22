<?php
declare(strict_types=1);
function map(array $arr, callable $callback): array
{
	$result = [];
	foreach ($arr as $key => $value) {
		$result[$key] = $callback($value);
	}
	return $result;
}
$numbers = array(1, 2, 3, 4, 5);
$squared = map($numbers, fn(int|float $n): int|float => $n ** 2);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Проверка map</title>
</head>
<body>
    <p>Исходный массив: <?= implode(', ', $numbers) ?></p>
    <p>Результат: <?= implode(', ', $squared) ?></p>
</body>
</html>
