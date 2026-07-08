<?php
declare(strict_types=1);

// Endpoint wrapper para registrar usuarios desde el front.
// Usa tu registro_db.php directamente.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode(['success' => false, 'message' => 'Método no permitido'], JSON_UNESCAPED_UNICODE);
  exit;
}

// Normalizamos campos esperados por registro_db.php:
// registro_db.php lee: name/email/password/confirm

$_POST['name'] = $_POST['name'] ?? ($_POST['nombre'] ?? '');
$_POST['email'] = $_POST['email'] ?? ($_POST['correo'] ?? '');

// password + confirm
$_POST['password'] = $_POST['password'] ?? ($_POST['pass'] ?? '');
$_POST['confirm']  = $_POST['confirm'] ?? ($_POST['confirmar'] ?? '');

require __DIR__ . '/registro_db.php';

