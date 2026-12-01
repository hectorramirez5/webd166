<?php

declare(strict_types=1);
require_once __DIR__ . '/db.php';

$message = '';
$isError = false;
try {
    $dbc = db_connect();
    $message = 'Connected to myblog using MySQLi with the utf8mb4 character set.';
    $dbc->close();
} catch (mysqli_sql_exception $error) {
    log_database_error($error);
    http_response_code(500);
    $message = 'A database conenction error occurred. Verify your local database settings.';
    $isError = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connect to MySQL - Error Handling</title>
    <link rel="stylesheet" href="blog.css">
</head>

<body>
    <main>
        <h1>Database Connection with Error Handling</h1>
        <p class="<? $isError ? 'error' : 'notice' ?>"><?= e($message) ?></p>
    </main>
</body>

</html>