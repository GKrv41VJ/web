<?php

/**
 * Выводит список всех посещенных пользователем страниц из сессии.
 *
 * @return void
 */
function renderVisitedPages(): void
{
    echo '<h2>Список посещённых страниц</h2>';

    if (empty($_SESSION['visited_pages']) || !is_array($_SESSION['visited_pages'])) {
        return;
    }

    echo '<ul>';
    foreach ($_SESSION['visited_pages'] as $page) {
        $safePage = htmlspecialchars($page, ENT_QUOTES, 'UTF-8');
        echo "<li>{$safePage}</li>";
    }
    echo '</ul>';
}

renderVisitedPages();
