<?php
/* Връзка с базата данни (PDO). Използване: db()->prepare(...) */

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = defined('DB_DSN')
        ? DB_DSN
        : 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('MODAR DB: ' . $e->getMessage());
        http_response_code(500);
        exit('Няма връзка с базата данни. Провери дали MySQL е пуснат в XAMPP и дали базата „modar“ е внесена.');
    }
    return $pdo;
}
