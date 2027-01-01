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

    if (!mysqli_select_db($conn, $db_name)) {
        throw new RuntimeException("Could not select the project database.");
    }
    $leaderColumns = mysqli_query($conn, "
        SELECT COUNT(*) AS total
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'families'
          AND COLUMN_NAME IN ('father_user_id', 'mother_user_id')
    ");
    $leaderColumnsExist = (int) mysqli_fetch_assoc($leaderColumns)["total"] === 2;
    $leaderForeignKeys = $leaderColumnsExist ? [
        "father_user_id" => "families_father_user_fk",
        "mother_user_id" => "families_mother_user_fk",
    ] : [];

    // Add these links after users exists because families references users too.
    foreach ($leaderForeignKeys as $column => $constraint) {
        $statement = mysqli_prepare($conn, "
            SELECT COUNT(*)
            FROM information_schema.TABLE_CONSTRAINTS
            WHERE CONSTRAINT_SCHEMA = DATABASE()
              AND TABLE_NAME = 'families'
              AND CONSTRAINT_NAME = ?
        ");
        mysqli_stmt_bind_param($statement, "s", $constraint);
        mysqli_stmt_execute($statement);
        mysqli_stmt_bind_result($statement, $exists);
        mysqli_stmt_fetch($statement);
        mysqli_stmt_close($statement);

        if (!$exists) {
            if (!mysqli_query($conn, "
                ALTER TABLE families
                ADD CONSTRAINT $constraint
                FOREIGN KEY ($column) REFERENCES users(id) ON DELETE SET NULL
            ")) {
                throw new RuntimeException(mysqli_error($conn));
            }
        }
    }

    mysqli_close($conn);
    echo "Database setup completed.";
} catch (Throwable $error) {
    http_response_code(500);
    echo "Database setup failed: " . htmlspecialchars($error->getMessage());
}
