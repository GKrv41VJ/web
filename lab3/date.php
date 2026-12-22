<?php
$now = time();
$birthday = strtotime('2027-05-11');
$hour = getdate()['hours'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Использование функций даты и времени</title>
</head>
<body>
	<h1>Использование функций даты и времени</h1>
	<?php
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

	echo "<p>$welcome</p>";

	setlocale(LC_ALL, 'ru_RU.UTF-8');
	$fmt = datefmt_create(
		'ru_RU',
		IntlDateFormatter::FULL,
		IntlDateFormatter::MEDIUM,
		null,
		IntlDateFormatter::GREGORIAN,
		"'Сегодня' d MMMM y 'года,' EEEE HH:mm:ss"
	);
	echo '<p>' . datefmt_format($fmt, $now) . '</p>';

	$diff = $birthday - $now;
	$days = floor($diff / 86400);
	$hours = floor(($diff % 86400) / 3600);
	$minutes = floor(($diff % 3600) / 60);
	$seconds = $diff % 60;

	echo "<p>До моего дня рождения осталось $days дней, $hours часов, $minutes минут и $seconds секунд</p>";
	?>
</body>
</html>
