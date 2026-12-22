<?php
declare(strict_types=1);
$swap = function (mixed &$a, mixed &$b): void {
	[$a, $b] = [$b, $a];
};
$a = 5;
$b = 8;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Проверка swap</title>
</head>
<body>
    <p>До: a = <?= $a ?>, b = <?= $b ?></p>
    <?php $swap($a, $b); ?>
    <p>После: a = <?= $a ?>, b = <?= $b ?></p>
</body>
</html>
