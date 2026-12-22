<?php
$ubuntuConfig = __DIR__ . "/../config/db.ubuntu.php";
$windowConfig = __DIR__ . "/../config/db.window.php";

if (file_exists($ubuntuConfig)) {
    require $ubuntuConfig;
} else {
    require $windowConfig;
}

try {
    // Connect without selecting a database because it may not exist yet.
    $conn = mysqli_connect($db_host, $db_user, $db_pass);
    if (!$conn || !mysqli_set_charset($conn, "utf8mb4")) {
        throw new RuntimeException("Database connection failed.");
    }

    $schema = file_get_contents(__DIR__ . "/schema.sql");
    if ($schema === false) {
        throw new RuntimeException("Could not read schema.sql.");
    }

    // Run the database and table statements in order.
    if (!mysqli_multi_query($conn, $schema)) {
        throw new RuntimeException(mysqli_error($conn));
    }

    while (mysqli_more_results($conn)) {
        if (!mysqli_next_result($conn)) {
            throw new RuntimeException(mysqli_error($conn));
        }
    }

    mysqli_close($conn);
    echo "Database setup completed.";
} catch (Throwable $error) {
    http_response_code(500);
    echo "Database setup failed: " . htmlspecialchars($error->getMessage());
}
