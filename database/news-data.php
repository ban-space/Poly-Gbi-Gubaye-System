<?php
require_once __DIR__ . '/../config/conn.php';

function getNews($conn, $limit = null)
{
    $sql = 'SELECT * FROM news ORDER BY published_date DESC, id DESC';
    if ($limit !== null) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getNewsById($conn, $newsId)
{
    $statement = mysqli_prepare($conn, 'SELECT * FROM news WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($statement, 'i', $newsId);
    mysqli_stmt_execute($statement);
    $result = mysqli_stmt_get_result($statement);
    $news = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($statement);

    return $news;
}
