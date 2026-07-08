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

$nombre = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$precioRaw = trim($_POST['precio'] ?? '');
$imagenFilePath = trim($_POST['imagenFilePath'] ?? '');

if ($nombre === '' || $descripcion === '' || $precioRaw === '' || $imagenFilePath === '') {
  respond(400, ['success' => false, 'message' => 'Faltan datos']);
}

$precio = (float)str_replace(['$', ' '], '', $precioRaw);

// Seguridad: evitamos rutas fuera del proyecto.
$baseDir = __DIR__;
$real = realpath($imagenFilePath);
if ($real === false) {
  $candidate = $baseDir . DIRECTORY_SEPARATOR . ltrim($imagenFilePath, '/\\');
  $real = realpath($candidate);
}
if ($real === false || strpos($real, $baseDir) !== 0) {
  respond(400, ['success' => false, 'message' => 'Ruta de imagen no permitida']);
}

if (!is_file($real)) {
  respond(400, ['success' => false, 'message' => 'La imagen no existe en la ruta enviada']);
}

$bytes = file_get_contents($real);
if ($bytes === false) {
  respond(500, ['success' => false, 'message' => 'No se pudo leer la imagen']);
}

$mime = mime_content_type($real);
if ($mime === false) {
  $mime = 'image/jpeg';
}

$base64 = base64_encode($bytes);
$dataUrl = 'data:' . $mime . ';base64,' . $base64;

try {
  $pdo = new PDO(
    "mysql:host={$mysqlHost};dbname={$dbName};charset=utf8mb4",
    $mysqlUser,
    $mysqlPass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
  );

  // Si tu front manda el nombre desde el título del archivo,
  // lo respetamos aquí.
  $stmt = $pdo->prepare('INSERT INTO prendas (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)');
  $stmt->execute([$nombre, $descripcion, $precio, $dataUrl]);

  respond(200, ['success' => true, 'message' => 'Prenda creada']);
} catch (Throwable $e) {
  respond(500, ['success' => false, 'message' => 'Error de base de datos']);
}

