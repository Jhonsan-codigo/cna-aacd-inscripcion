<?php
/**
 * Conexión a la base de datos CNA AACD
 * Configuración para MySQL/MariaDB con soporte de variables de entorno Render.
 * USANDO operador Elvis (?:) para nunca tomar valores vacíos.
 *
 * Variables de entorno (con respaldos obligatorios):
 *   DB_HOST     → 127.0.0.1 (obligatorio para Render Docker)
 *   DB_PORT     → 3306 (por defecto)
 *   DB_NAME     → cna_aacd (por defecto)
 *   DB_USER     → root (por defecto)
 *   DB_PASS     → (vacío por defecto)
 */

// --- FORZAR 127.0.0.1 usando operador Elvis (?:) ---
$host     = getenv('DB_HOST') ?: '127.0.0.1';
$port     = getenv('DB_PORT')     ?: '3306';
$dbname   = getenv('DB_NAME')     ?: 'cna_aacd';
$username = getenv('DB_USER')     ?: 'root';
$password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

// --- Asegurar carpeta uploads ---
$rutaUploads = __DIR__ . '/../uploads';
if (!is_dir($rutaUploads)) {
    mkdir($rutaUploads, 0777, true);
}

// --- Opciones PDO ---
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// --- Construir DSN forzando 127.0.0.1 ---
$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    $pdo->exec("SET NAMES utf8mb4");
} catch (\PDOException $e) {
    // En producción, loguear el error y mostrar mensaje genérico
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión a la base de datos',
        'error' => $e->getMessage()
    ]);
    exit;
}