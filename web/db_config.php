<?php
/**
 * Database connection helper.
 *
 * Credentials are NOT stored in source control. They are resolved in this order:
 *   1. web/config.local.php  (git-ignored; copy from config.example.php)
 *   2. Environment variables: DB_HOST, DB_NAME, DB_USER, DB_PASS
 *   3. Safe local defaults (XAMPP: root user with an empty password)
 */
function getDBConnection() {
    $config = [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'name' => getenv('DB_NAME') ?: 'votesphere_db',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ];

    $local = __DIR__ . '/config.local.php';
    if (file_exists($local)) {
        $config = array_merge($config, require $local);
    }

    try {
        $dsn = "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $config['user'], $config['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die(json_encode(['success' => false, 'message' => 'DB connection failed']));
    }
}
