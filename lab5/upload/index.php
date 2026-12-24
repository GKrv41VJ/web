<?php

/**
 * Возвращает список файлов изображений в указанном каталоге.
 *
 * @param string $dirPath Путь к каталогу.
 * @return array Массив имен файлов изображений.
 */
function getImagesFromDirectory(string $dirPath): array
{
    $files = scandir($dirPath);
    if ($files === false) {
        return [];
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $images = [];

    foreach ($files as $file) {
        $fullPath = $dirPath . '/' . $file;
        if (!is_file($fullPath)) {
            continue;
        }

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (in_array($extension, $allowedExtensions, true)) {
            $images[] = $file;
        }
    }

    return $images;
}

/**
 * Выводит HTML-разметку галереи для переданного списка изображений.
 *
 * @param array $images Массив имен файлов изображений.
 * @return void
 */
function renderGallery(array $images): void
{
    if (empty($images)) {
        echo '<p class="empty">В каталоге пока нет загруженных изображений.</p>';
        return;
    }

    echo '<div class="gallery">';
    foreach ($images as $image) {
        $safeSrc = htmlspecialchars($image, ENT_QUOTES, 'UTF-8');
        echo '<div class="gallery-item">';
        echo '<a href="' . $safeSrc . '" target="_blank">';
        echo '<img src="' . $safeSrc . '" alt="' . $safeSrc . '">';
        echo '</a>';
        echo '</div>';
    }
    echo '</div>';
}

$images = getImagesFromDirectory(__DIR__);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея загруженных изображений</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
            color: #333;
        }
        h1 {
            margin-bottom: 10px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #0066cc;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
        }
        .gallery-item {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            aspect-ratio: 1 / 1;
        }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.2s ease;
        }
        .gallery-item img:hover {
            transform: scale(1.03);
        }
        .empty {
            color: #666;
        }
    </style>
</head>
<body>

<h1>Галерея изображений</h1>
<a class="back-link" href="../upload.php">&larr; Вернуться к загрузке файлов</a>

<?php
renderGallery($images);
?>

</body>
</html>
