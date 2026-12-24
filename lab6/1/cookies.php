<?php

/**
 * Очищает и фильтрует строковое значение из cookie.
 *
 * @param string $value Исходная строка.
 * @return string Отфильтрованная строка.
 */
function sanitizeCookieValue(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Устанавливает cookie для счетчика посещений и даты последнего визита на 1 сутки.
 *
 * @param int $visitCount Текущее количество посещений.
 * @param string $currentDate Текущие дата и время визита.
 * @return void
 */
function updateVisitCookies(int $visitCount, string $currentDate): void
{
    $expire = time() + 86400;
    setcookie('visit_count', (string)$visitCount, $expire);
    setcookie('last_visit', $currentDate, $expire);
}

/**
 * Выводит приветствие или статистику посещений пользователя.
 *
 * @param int $visitCount Счетчик посещений.
 * @param string $lastVisit Дата и время предыдущего посещения.
 * @return void
 */
function renderVisitInfo(int $visitCount, string $lastVisit): void
{
    if ($visitCount === 1) {
        echo '<p>Добро пожаловать!</p>';
    } else {
        echo "<p>Вы зашли на страницу {$visitCount} раз</p>";
        if ($lastVisit !== '') {
            echo "<p>Последнее посещение: {$lastVisit}</p>";
        }
    }
}

$visitCount = 0;
if (isset($_COOKIE['visit_count'])) {
    $visitCount = (int)$_COOKIE['visit_count'];
}
$visitCount++;

$lastVisit = '';
if (isset($_COOKIE['last_visit'])) {
    $lastVisit = sanitizeCookieValue($_COOKIE['last_visit']);
}

$currentDate = date('d-m-Y H:i:s');
updateVisitCookies($visitCount, $currentDate);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Последний визит</title>
</head>
<body>

<h1>Последний визит</h1>

<?php
renderVisitInfo($visitCount, $lastVisit);
?>

</body>
</html>
