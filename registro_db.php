<?php
// registro_db.php
// Recibe POST: nombre, email, password, confirm
// Crea BD/tabla si no existen y guarda usuario.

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

$nombre = trim($_POST['name'] ?? $_POST['nombre'] ?? '');
$email  = trim($_POST['email'] ?? '');
$pass   = (string)($_POST['password'] ?? '');
$conf   = (string)($_POST['confirm'] ?? '');

if ($nombre === '' || $email === '' || $pass === '' || $conf === '') {
  respond(400, ['success' => false, 'message' => 'Faltan datos']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respond(400, ['success' => false, 'message' => 'Email inválido']);
}

if ($pass !== $conf) {
  respond(400, ['success' => false, 'message' => 'Las contraseñas no coinciden']);
}

if (mb_strlen($pass) < 6) {
  respond(400, ['success' => false, 'message' => 'La contraseña debe tener al menos 6 caracteres']);
}

// Config XAMPP (ajusta si tu contraseña de root es diferente)
$mysqlHost = 'localhost';
$mysqlUser = 'root';
$mysqlPass = '';
$dbName    = 'dulce mujer';

try {
  $pdo = new PDO(
    "mysql:host={$mysqlHost};charset=utf8mb4",
    $mysqlUser,
    $mysqlPass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
  );

  $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

  $pdoDb = new PDO(
    "mysql:host={$mysqlHost};dbname={$dbName};charset=utf8mb4",
    $mysqlUser,
    $mysqlPass,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
  );

  $pdoDb->exec("
    CREATE TABLE IF NOT EXISTS `usuarios` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `nombre` VARCHAR(120) NOT NULL,
      `email` VARCHAR(190) NOT NULL,
      `password_hash` VARCHAR(255) NOT NULL,
      `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `uk_usuarios_email` (`email`)
    ) ENGINE=InnoDB;
  ");

  $check = $pdoDb->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
  $check->execute([$email]);
  if ($check->fetch()) {
    respond(409, ['success' => false, 'message' => 'Este email ya está registrado']);
  }

  $hash = password_hash($pass, PASSWORD_DEFAULT);

  $ins = $pdoDb->prepare('INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)');
  $ins->execute([$nombre, $email, $hash]);

  respond(200, ['success' => true, 'message' => 'Registro exitoso']);
} catch (Throwable $e) {
  respond(500, ['success' => false, 'message' => 'Error de servidor']);
}

