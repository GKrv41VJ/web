<?php
declare(strict_types=1);
$swap = function (mixed &$a, mixed &$b): void {
	[$a, $b] = [$b, $a];
};
$a = 5;
$b = 8;
$swap($a, $b);

