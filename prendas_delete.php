<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function respond(int $code, array $payload): never {
  http_response_code($code);
  echo json_encode($payload, JSON_UNESCAPED_UNICODE);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  respond(405, ['success' => false, 'message' => 'Método no permitido']);
}

$mysqlHost = 'localhost';
$mysqlUser = 'root';
$mysqlPass = '';
$dbName    = 'dulce mujer';

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
  respond(400, ['success' => false, 'message' => 'ID inválido']);
}

try {
    $pdo = new PDO(
        "mysql:host={$mysqlHost};dbname={$dbName};charset=utf8mb4",
        $mysqlUser,
        $mysqlPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare('DELETE FROM prendas WHERE id = ?');
    $stmt->execute([$id]);

    respond(200, ['success' => true, 'message' => 'Prenda eliminada']);
} catch (Throwable $e) {
    respond(500, ['success' => false, 'message' => 'Error de base de datos']);
}

