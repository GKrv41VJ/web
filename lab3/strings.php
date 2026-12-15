<?php
    declare(strict_types=1);
    $login = 'User';
    $password = 'megaP@ssw0rd';
    $name = 'иван';
    $email = 'ivan@petrov.ru';
    $code = '<?=$login?>';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Использование функций обработки строк</title>
</head>
<body>
<?php
$login = strtolower(trim($login));
echo "Логин: " . $login . "<br>";

/**
 * Проверяет пароль на соответствие требованиям сложности.
 * @param string $pass Пароль. Минимум: 8 символов, одна заглавная латинская буква, одна строчная латинская буква, одна цифра.
 * @return bool Возвращает true, если пароль надежный, иначе false.
 */
function checkPassword(string $pass): bool {
    if (strlen($pass) < 8) {
        return false;
    }
    if (!preg_match('/[A-Z]/', $pass)) {
        return false;
    }
    if (!preg_match('/[a-z]/', $pass)) {
        return false;
    }
    if (!preg_match('/[0-9]/', $pass)) {
        return false;
    }
    return true;
}
echo "Пароль надежный: " . (checkPassword($password) ? "Да" : "Нет") . "<br>";
$name = mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1);
echo "Имя: " . $name . "<br>";
$isEmailValid = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
echo "Email корректный: " . ($isEmailValid ? "Да" : "Нет") . "<br>";
echo "Код: " . htmlspecialchars($code) . "<br>";
?>
</body>
</html>