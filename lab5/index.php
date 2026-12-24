<?php

define('DB_FILE', __DIR__ . '/db/users.txt');

/**
 * Проверяет наличие директории для БД, создает её при необходимости и задает права 0755.
 *
 * @param string $dirPath Путь к директории.
 * @return void
 */
function ensureDbDirectory(string $dirPath): void
{
    if (!is_dir($dirPath)) {
        mkdir($dirPath, 0755, true);
    } else {
        @chmod($dirPath, 0755);
    }
}

/**
 * Очищает и фильтрует пользовательскую строку.
 *
 * @param string $data Исходная строка из формы.
 * @return string Отфильтрованная строка.
 */
function sanitizeInput(string $data): string
{
    $data = trim($data);
    $data = strip_tags($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');

    return $data;
}

/**
 * Записывает данные пользователя в текстовый файл.
 *
 * @param string $filename Путь к файлу.
 * @param string $firstName Имя пользователя.
 * @param string $lastName Фамилия пользователя.
 * @return bool Возвращает true при успешной записи или false при ошибке.
 */
function saveUserToFile(string $filename, string $firstName, string $lastName): bool
{
    $record = $firstName . ' ' . $lastName . PHP_EOL;
    $handle = fopen($filename, 'a');

    if ($handle === false) {
        return false;
    }

    fwrite($handle, $record);
    fclose($handle);

    return true;
}

/**
 * Выводит список пользователей из файла и его размер в байтах.
 *
 * @param string $filename Путь к файлу.
 * @return void
 */
function renderUsersFromFile(string $filename): void
{
    if (!file_exists($filename)) {
        return;
    }

    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!empty($lines)) {
        echo '<h2>Список пользователей:</h2>';
        foreach ($lines as $index => $line) {
            $lineNumber = $index + 1;
            echo "<p>{$lineNumber}. {$line}</p>";
        }
    }

    $fileSize = filesize($filename);
    echo "<p><strong>Размер файла:</strong> {$fileSize} байт</p>";
}

ensureDbDirectory(dirname(DB_FILE));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['fname']) && !empty($_POST['lname'])) {
        $fname = sanitizeInput($_POST['fname']);
        $lname = sanitizeInput($_POST['lname']);

        if ($fname !== '' && $lname !== '') {
            saveUserToFile(DB_FILE, $fname, $lname);
        }
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с файлами</title>
</head>
<body>

<h1>Заполните форму</h1>

<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">

Имя: <input type="text" name="fname"><br>
Фамилия: <input type="text" name="lname"><br>

<br>

<input type="submit" value="Отправить!">

</form>

<?php
renderUsersFromFile(DB_FILE);
?>

<hr>
<p><a href="upload.php">Перейти к загрузке файлов</a></p>

</body>
</html>
