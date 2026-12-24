<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Устанавливает соединение с базой данных MySQL и задает кодировку.
 *
 * @return mysqli Объект подключения к базе данных.
 */
function connectDatabase(): mysqli
{
    $connection = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if (!$connection) {
        die('Ошибка подключения к БД: ' . mysqli_connect_error());
    }

    mysqli_set_charset($connection, DB_CHARSET);

    return $connection;
}

/**
 * Очищает, экранирует и подготавливает строку для безопасной вставки в SQL-запрос.
 *
 * @param mysqli $connection Активное соединение с БД.
 * @param string $value Исходная строка из формы.
 * @return string Отфильтрованная строка.
 */
function sanitizeSqlInput(mysqli $connection, string $value): string
{
    $cleaned = trim($value);
    $cleaned = htmlspecialchars($cleaned, ENT_QUOTES, 'UTF-8');

    return mysqli_real_escape_string($connection, $cleaned);
}

/**
 * Добавляет новое сообщение в таблицу msgs.
 *
 * @param mysqli $connection Активное соединение с БД.
 * @param string $name Имя автора.
 * @param string $email E-mail автора.
 * @param string $msg Текст сообщения.
 * @return bool Возвращает true при успешной вставке, иначе false.
 */
function addMessage(mysqli $connection, string $name, string $email, string $msg): bool
{
    $safeName = sanitizeSqlInput($connection, $name);
    $safeEmail = sanitizeSqlInput($connection, $email);
    $safeMsg = sanitizeSqlInput($connection, $msg);

    $query = "INSERT INTO msgs (name, email, msg) VALUES ('{$safeName}', '{$safeEmail}', '{$safeMsg}')";

    return (bool)mysqli_query($connection, $query);
}

/**
 * Удаляет сообщение из таблицы msgs по его идентификатору.
 *
 * @param mysqli $connection Активное соединение с БД.
 * @param int $id Идентификатор удаляемой записи.
 * @return bool Возвращает true при успешном удалении, иначе false.
 */
function deleteMessage(mysqli $connection, int $id): bool
{
    if ($id <= 0) {
        return false;
    }

    $query = "DELETE FROM msgs WHERE id = {$id}";

    return (bool)mysqli_query($connection, $query);
}

/**
 * Выводит количество сообщений и список записей со ссылками на удаление.
 *
 * @param mysqli_result $result Результат выборки из таблицы msgs.
 * @return void
 */
function renderMessages(mysqli_result $result): void
{
    $rowCount = mysqli_num_rows($result);
    echo "<p>Всего записей в гостевой книге: {$rowCount}</p>";

    while ($row = mysqli_fetch_assoc($result)) {
        $id = (int)$row['id'];
        echo '<hr>';
        echo "<p><a href=\"mailto:{$row['email']}\">{$row['name']}</a></p>";
        echo '<p>' . nl2br($row['msg']) . '</p>';
        echo "<p><a href=\"{$_SERVER['PHP_SELF']}?del={$id}\" onclick=\"return confirm('Вы уверены, что хотите удалить сообщение?');\">Удалить</a></p>";
    }
}

$db = connectDatabase();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['msg'])) {
        addMessage($db, (string)$_POST['name'], (string)$_POST['email'], (string)$_POST['msg']);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['del'])) {
    $deleteId = (int)trim((string)$_GET['del']);
    deleteMessage($db, $deleteId);

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$selectQuery = 'SELECT id, name, email, msg FROM msgs ORDER BY id DESC';
$messagesResult = mysqli_query($db, $selectQuery);
mysqli_close($db);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

Ваше имя:<br>
<input type="text" name="name"><br>
Ваш E-mail:<br>
<input type="email" name="email"><br>
Сообщение:<br>
<textarea name="msg" cols="50" rows="5"></textarea><br>
<br>
<input type="submit" value="Добавить!">

</form>

<?php
if ($messagesResult instanceof mysqli_result) {
    renderMessages($messagesResult);
}
?>

</body>
</html>
