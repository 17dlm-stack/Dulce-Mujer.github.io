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

$email  = trim($_POST['email'] ?? '');
$pass   = (string)($_POST['password'] ?? '');

if ($email === '' || $pass === '') {
  respond(400, ['success' => false, 'message' => 'Faltan datos']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respond(400, ['success' => false, 'message' => 'Email inválido']);
}

try {
  $pdoDb = new PDO(
    "mysql:host={$mysqlHost};dbname={$dbName};charset=utf8mb4",
    $mysqlUser,
    $mysqlPass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
  );

  $stmt = $pdoDb->prepare('SELECT id, nombre, email, password_hash FROM usuarios WHERE email = ? LIMIT 1');
  $stmt->execute([$email]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$user) {
    respond(401, ['success' => false, 'message' => 'Credenciales inválidas']);
  }

  if (!password_verify($pass, $user['password_hash'])) {
    respond(401, ['success' => false, 'message' => 'Credenciales inválidas']);
  }

  // Nota: sin sesiones, solo validamos.
  respond(200, ['success' => true, 'message' => 'Login exitoso', 'user' => [
    'id' => (int)$user['id'],
    'nombre' => $user['nombre'],
    'email' => $user['email']
  ]]);
} catch (Throwable $e) {
  respond(500, ['success' => false, 'message' => 'Error de servidor']);
}

