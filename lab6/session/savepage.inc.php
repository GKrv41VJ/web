<?php

/**
 * Сохраняет путь к текущей посещенной странице в массив сессии.
 *
 * @param string $pageUrl Путь к текущей странице.
 * @return void
 */
function saveVisitedPage(string $pageUrl): void
{
    if (!isset($_SESSION['visited_pages']) || !is_array($_SESSION['visited_pages'])) {
        $_SESSION['visited_pages'] = [];
    }

    $_SESSION['visited_pages'][] = $pageUrl;
}

saveVisitedPage($_SERVER['PHP_SELF']);
