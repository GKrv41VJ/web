<?php

define('UPLOAD_DIR', __DIR__ . '/upload');

/**
 * Проверяет наличие директории для загрузок, создает её при необходимости и задает права 0755.
 *
 * @param string $dirPath Путь к директории.
 * @return void
 */
function ensureUploadDirectory(string $dirPath): void
{
    if (!is_dir($dirPath)) {
        mkdir($dirPath, 0755, true);
    } else {
        @chmod($dirPath, 0755);
    }
}

/**
 * Выводит информацию о загруженном файле и сохраняет JPEG-изображение с именем SHA-256.
 *
 * @param array $file Элемент массива $_FILES.
 * @param string $uploadDir Путь к директории для сохранения.
 * @return void
 */
function handleFileUpload(array $file, string $uploadDir): void
{
    $name = htmlspecialchars($file['name'], ENT_QUOTES, 'UTF-8');
    $size = (int)$file['size'];
    $tmpName = htmlspecialchars($file['tmp_name'], ENT_QUOTES, 'UTF-8');
    $error = (int)$file['error'];

    $mimeType = 'Не определен';
    if ($error === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) {
        $detectedType = mime_content_type($file['tmp_name']);
        if ($detectedType !== false) {
            $mimeType = $detectedType;
        }
    }

    echo '<p><strong>Имя файла:</strong> ' . $name . '</p>';
    echo '<p><strong>Размер:</strong> ' . $size . ' байт</p>';
    echo '<p><strong>Имя временного файла:</strong> ' . $tmpName . '</p>';
    echo '<p><strong>Тип файла:</strong> ' . htmlspecialchars($mimeType, ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><strong>Код ошибки:</strong> ' . $error . '</p>';

    if ($error === UPLOAD_ERR_OK && $mimeType === 'image/jpeg') {
        $hashName = hash_file('sha256', $file['tmp_name']) . '.jpg';
        $destination = $uploadDir . '/' . $hashName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            echo '<p><strong>Файл успешно загружен:</strong> ' . $hashName . '</p>';
        }
    }
}

ensureUploadDirectory(UPLOAD_DIR);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Загрузка файла на сервер</title>
</head>
 <body>
  <div>
   <?php
   if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
       handleFileUpload($_FILES['fupload'], UPLOAD_DIR);
   }
   ?>
  </div>
  <form enctype="multipart/form-data"
        action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
    <p>
      <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
      <input type="file"   name="fupload"><br>
      <button type="submit">Загрузить</button>
    </p>
   </form>

   <p><a href="upload/">Перейти в каталог загруженных файлов</a></p>
 </body>
</html>
