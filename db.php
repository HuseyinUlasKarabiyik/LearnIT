<?php
declare(strict_types=1);

/**
 * PDO üzerinden MySQL/MariaDB veritabanı bağlantısı döndürür.
 */
function getDbConnection(): PDO
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $dbName = getenv('DB_NAME') ?: 'learnit';
    $user = getenv('DB_USER') ?: 'ulas';
    $pass = getenv('DB_PASS') ?: '1234';

    $dsn = "mysql:host={$host};dbname={$dbName};charset=utf8mb4";

    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
