<?php

declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

/**
 * Автоматически подключает файл класса по его полному имени.
 *
 * @param string $className Полное имя класса с пространством имён.
 * @return void
 */
function autoloadClass(string $className): void
{
    $relativeClass = str_replace('App\\', 'src/', $className);
    $file = __DIR__ . '/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
}

spl_autoload_register('autoloadClass');

$user1 = new User('Иван Вова', 'WOWwtf', 'dfghjkuytf123');
$user2 = new User('Коля Кока', 'CocaCola', 'drink1313');
$user3 = new User('Алексей Сидор', 'sidor', 'secret789');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Генерал капитан', 'admin', 'qwerty1234', 'Администратор');
$user->showInfo();
