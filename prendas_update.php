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
$nombre = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$precioRaw = trim($_POST['precio'] ?? '');
$imagen = trim($_POST['imagen'] ?? '');

if ($id <= 0 || $nombre === '' || $descripcion === '' || $precioRaw === '' || $imagen === '') {
  respond(400, ['success' => false, 'message' => 'Faltan datos']);
}

$precio = (float)str_replace(['$', ' '], '', $precioRaw);

if (!filter_var($imagen, FILTER_VALIDATE_URL)) {
  respond(400, ['success' => false, 'message' => 'Imagen debe ser una URL válida']);
}

try {
    $pdo = new PDO(
        "mysql:host={$mysqlHost};dbname={$dbName};charset=utf8mb4",
        $mysqlUser,
        $mysqlPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare('UPDATE prendas SET nombre = ?, descripcion = ?, precio = ?, imagen = ? WHERE id = ?');
    $stmt->execute([$nombre, $descripcion, $precio, $imagen, $id]);

    respond(200, ['success' => true, 'message' => 'Prenda actualizada']);
} catch (Throwable $e) {
    respond(500, ['success' => false, 'message' => 'Error de base de datos']);
}

