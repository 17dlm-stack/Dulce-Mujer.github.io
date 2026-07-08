<?php
// init_db.php
// Inicializa la base de datos y tablas necesarias.
// Ejecuta este archivo una vez (por ejemplo abriendo en el navegador) para crear el esquema.

declare(strict_types=1);

header('Content-Type: text/plain; charset=utf-8');

function buildBase64Image(?string $path): ?string {
    if ($path === null || $path === '' || !file_exists($path)) {
        return null;
    }

    $bytes = @file_get_contents($path);
    if ($bytes === false || $bytes === '') {
        return null;
    }

    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mime = match ($ext) {
        'jpg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        default => 'image/jpeg',
    };

    return 'data:' . $mime . ';base64,' . base64_encode($bytes);
}

$mysqlHost = 'localhost';
$mysqlUser = 'root';
$mysqlPass = '';
$dbName    = 'dulce mujer';

try {
    // Conexión para crear BD
    $pdo = new PDO(
        "mysql:host={$mysqlHost};charset=utf8mb4",
        $mysqlUser,
        $mysqlPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec(
        "CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
    );

    // Conexión ya con la BD
    $pdoDb = new PDO(
        "mysql:host={$mysqlHost};dbname={$dbName};charset=utf8mb4",
        $mysqlUser,
        $mysqlPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Tabla de usuarios (flujo registro_db.php)
    $pdoDb->exec(
        "CREATE TABLE IF NOT EXISTS `usuarios` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `nombre` VARCHAR(120) NOT NULL,
            `email` VARCHAR(190) NOT NULL,
            `password_hash` VARCHAR(255) NOT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_usuarios_email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    // Tabla de clientes/registros normales (flujo registro_cliente.php)
    $pdoDb->exec(
        "CREATE TABLE IF NOT EXISTS `datos` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `nombre` VARCHAR(120) NOT NULL,
            `correo` VARCHAR(190) NOT NULL,
            `password_hash` VARCHAR(255) NOT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uk_datos_correo` (`correo`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    // Tabla alternativa que aparece en admin_redirigido.php (por si aplica)
    $pdoDb->exec(
        "CREATE TABLE IF NOT EXISTS `datos del cliente` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `nombre` VARCHAR(120) NOT NULL,
            `correo` VARCHAR(190) NOT NULL,
            `telefono` VARCHAR(60) NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    // Tabla de prendas para CRUD del front (index.html)
    $pdoDb->exec(
        "CREATE TABLE IF NOT EXISTS `prendas` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `nombre` VARCHAR(120) NOT NULL,
            `descripcion` TEXT NOT NULL,
            `precio` DECIMAL(10,2) NOT NULL,
            `imagen` TEXT NOT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );

    // Sembrar prendas iniciales mediante una estructura fija definida manualmente.
    // Nombres exactos según el contenido real de la carpeta IMG.
    // (Los espacios importan.)
    $img1 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'buso cuello redondo.jpg');
    $img2 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'camisa.jpg');
    $img3 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'camiseta.jpg');
    $img4 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'chaqueta.jpg');
    $img5 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'croptop.webp');
    $img6 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'esqueleto.webp');
    $img7 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'falda.jpg');
    $img8 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'pantalon burda.webp');
    $img9 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'pantalon deportivo.jpg');
    $img10 = buildBase64Image(__DIR__ . DIRECTORY_SEPARATOR . 'IMG' . DIRECTORY_SEPARATOR . 'vestido.webp');


    $prendasIniciales = [
        [
            'Buso cuello redondo',
            'Prenda cómoda y versátil para el día a día.',
            45000.00,
            $img1
        ],
        [
            'Camiseta cuello redondo',
            'Diseño cómodo para uso diario.',
            32000.00,
            $img2
        ],
        [
            'Camisa',
            'Prenda casual con estilo moderno.',
            38000.00,
            $img3
        ],
        [
            'Camiseta',
            'Modelo básico con excelente caída.',
            28000.00,
            $img4
        ],
        [
            'Chaqueta',
            'Ideal para un look elegante y resistente.',
            76000.00,
            $img5
        ],
        [
            'Esqueleto',
            'Estilo atrevido y contemporáneo.',
            59000.00,
            $img6
        ],
        [
            'Falda',
            'Diseño femenino y sofisticado.',
            54000.00,
            $img7
        ],
        [
            'Pantalón burda',
            'Prenda cómoda con acabado premium.',
            62000.00,
            $img8
        ],
        [
            'Pantalón deportivo',
            'Perfecto para ejercicio y estilo casual.',
            48000.00,
            $img9
        ],
        [
            'Vestido',
            'Versión elegante para ocasiones especiales.',
            68000.00,
            $img10
        ],
    ];

    $pdoDb->exec('DELETE FROM prendas');

    $insPrenda = $pdoDb->prepare('INSERT INTO prendas (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)');
    $importedPrendas = 0;

    foreach ($prendasIniciales as $prenda) {
        [$nombre, $descripcion, $precio, $imagen] = $prenda;

        if ($imagen === null) {
            continue;
        }

        $insPrenda->execute([$nombre, $descripcion, $precio, $imagen]);
        $importedPrendas++;
    }

    // Sembrar un usuario admin inicial (por email) si no existe.
    $adminEmail = '17danielm2009@gmail.com';
    $adminNombre = 'Admin';
    $adminPasswordPlain = '17danielm2009';

    $adminHash = password_hash($adminPasswordPlain, PASSWORD_DEFAULT);

    $checkAdmin = $pdoDb->prepare('SELECT id FROM usuarios WHERE email = ? LIMIT 1');
    $checkAdmin->execute([$adminEmail]);

    if (!$checkAdmin->fetch()) {
        $insAdmin = $pdoDb->prepare('INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)');
        $insAdmin->execute([$adminNombre, $adminEmail, $adminHash]);
    }

    echo "OK: Base de datos y tablas inicializadas/actualizadas correctamente.\n";
    echo "DB: {$dbName}\n";
    echo "Tablas: usuarios, datos, datos del cliente, prendas.\n";
    echo "Admin sembrado en 'usuarios' con email {$adminEmail}.\n";
    echo "Prendas iniciales insertadas manualmente: {$importedPrendas}.\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo "ERROR: " . $e->getMessage() . "\n";
}

