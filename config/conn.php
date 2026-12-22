<?php
$ubuntuConfig = __DIR__ . "/db.ubuntu.php";
$windowConfig = __DIR__ . "/db.window.php";

if (file_exists($ubuntuConfig)) {
    require $ubuntuConfig;
} else {
    require $windowConfig;
}

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
