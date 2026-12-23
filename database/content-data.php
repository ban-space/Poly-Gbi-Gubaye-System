<?php
require_once __DIR__ . "/../config/conn.php";

function getCourses($conn)
{
    $result = mysqli_query($conn, "SELECT * FROM courses ORDER BY id");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getNews($conn, $limit = null)
{
    $sql = "SELECT * FROM news ORDER BY published_date DESC, id DESC";
    if ($limit !== null) {
        $sql .= " LIMIT " . (int) $limit;
    }
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
