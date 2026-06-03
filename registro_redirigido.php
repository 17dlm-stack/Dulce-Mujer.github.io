<?php
// registro_cliente.php
// Recibe: nombre, correo, password, confirm (POST desde el panel admin de index.html)
// Inserta en la tabla `datos` de tu BD.
 
declare(strict_types=1);
 
// ── Conexión — ajusta estos valores en XAMPP ────────────────────────────────
$mysqlHost = 'localhost';
$mysqlUser = 'root';
$mysqlPass = '';          // contraseña de root en XAMPP (vacía por defecto)
$dbName    = 'dulce mujer';
// ────────────────────────────────────────────────────────────────────────────
 
if (!isset($_POST['registro'])) {
    http_response_code(400);
    exit('Acceso no permitido');
}
 
$nombre  = trim($_POST['nombre']   ?? '');
$correo  = trim($_POST['correo']   ?? '');
$pass    = (string)($_POST['password'] ?? '');
$confirm = (string)($_POST['confirm']  ?? '');
 
// ── Validación servidor ──────────────────────────────────────────────────────
if ($nombre === '' || $correo === '' || $pass === '' || $confirm === '') {
    http_response_code(400);
    exit('Todos los campos son obligatorios.');
}
 
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('El correo no es válido.');
}
 
if ($pass !== $confirm) {
    http_response_code(400);
    exit('Las contraseñas no coinciden.');
}
 
if (mb_strlen($pass) < 6) {
    http_response_code(400);
    exit('La contraseña debe tener al menos 6 caracteres.');
}
 
// ── Conexión y query con prepared statement ──────────────────────────────────
try {
    $pdo = new PDO(
        "mysql:host={$mysqlHost};dbname={$dbName};charset=utf8mb4",
        $mysqlUser,
        $mysqlPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
 
    // Crea la tabla si no existe
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `datos` (
            `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `nombre`        VARCHAR(120) NOT NULL,
            `correo`        VARCHAR(190) NOT NULL,
            `password_hash` VARCHAR(255) NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_datos_correo` (`correo`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
 
    // Verificar correo duplicado
    $check = $pdo->prepare('SELECT id FROM datos WHERE correo = ? LIMIT 1');
    $check->execute([$correo]);
    if ($check->fetch()) {
        http_response_code(409);
        exit('Este correo ya está registrado.');
    }
 
    $hash = password_hash($pass, PASSWORD_DEFAULT);
 
    $stmt = $pdo->prepare(
        "INSERT INTO datos (nombre, correo, password_hash) VALUES (?, ?, ?)"
    );
    $stmt->execute([$nombre, $correo, $hash]);
 
    http_response_code(200);
    echo 'ok';
 
} catch (PDOException $e) {
    http_response_code(500);
    exit('Error de base de datos.');
}
 