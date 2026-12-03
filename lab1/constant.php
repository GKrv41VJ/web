<?php
define('a_const', 'абвгд');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Константы</title>
</head>
<body>
	<h1>Константы</h1>
	<?php
	if (defined('a_const')) {
		echo a_const . '<br>';
	}

	echo PHP_VERSION . '<br>';
	echo __DIR__ . '<br>';
	?>
</body>
</html>
