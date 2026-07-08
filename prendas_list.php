<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

$mysqlHost = 'localhost';
$mysqlUser = 'root';
$mysqlPass = '';
$dbName    = 'dulce mujer';

try {
    $pdo = new PDO(
        "mysql:host={$mysqlHost};dbname={$dbName};charset=utf8mb4",
        $mysqlUser,
        $mysqlPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->query('SELECT id, nombre, descripcion, precio, imagen FROM prendas ORDER BY id DESC');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'data' => $rows], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error de base de datos'], JSON_UNESCAPED_UNICODE);
}

