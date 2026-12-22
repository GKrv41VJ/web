<?php
date_default_timezone_set('Europe/Moscow');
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

	$months = [
		1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
		5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
		9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря'
	];
	$daysOfWeek = [
		'воскресенье', 'понедельник', 'вторник', 'среда',
		'четверг', 'пятница', 'суббота'
	];

	$d = date('j', $now);
	$m = $months[(int)date('n', $now)];
	$y = date('Y', $now);
	$w = $daysOfWeek[(int)date('w', $now)];
	$t = date('H:i:s', $now);

	echo "<p>Сегодня $d $m $y года, $w $t</p>";

	$diff = $birthday - $now;
	$days = floor($diff / 86400);
	$hours = floor(($diff % 86400) / 3600);
	$minutes = floor(($diff % 3600) / 60);
	$seconds = $diff % 60;

	echo "<p>До моего дня рождения осталось $days дней, $hours часов, $minutes минут и $seconds секунд</p>";
	?>
</body>
</html>
