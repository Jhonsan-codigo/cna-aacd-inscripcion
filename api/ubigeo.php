<?php
/**
 * API para consulta de Ubigeos (Departamentos, Provincias, Distritos)
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/conexion.php';

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'departamentos':
            $stmt = $pdo->query("SELECT id_departamento, nombre FROM departamentos ORDER BY nombre ASC");
            $departamentos = $stmt->fetchAll();
            echo json_encode([
                'success' => true,
                'data' => $departamentos
            ]);
            break;

        case 'provincias':
            $id_departamento = $_GET['id_departamento'] ?? '';
            if (empty($id_departamento)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Parámetro id_departamento requerido']);
                exit;
            }
            $stmt = $pdo->prepare("SELECT id_provincia, nombre, id_departamento FROM provincias WHERE id_departamento = ? ORDER BY nombre ASC");
            $stmt->execute([$id_departamento]);
            $provincias = $stmt->fetchAll();
            echo json_encode([
                'success' => true,
                'data' => $provincias
            ]);
            break;

        case 'distritos':
            $id_provincia = $_GET['id_provincia'] ?? '';
            if (empty($id_provincia)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Parámetro id_provincia requerido']);
                exit;
            }
            $stmt = $pdo->prepare("SELECT id_distrito, nombre, id_provincia, id_departamento FROM distritos WHERE id_provincia = ? ORDER BY nombre ASC");
            $stmt->execute([$id_provincia]);
            $distritos = $stmt->fetchAll();
            echo json_encode([
                'success' => true,
                'data' => $distritos
            ]);
            break;

        case 'todos':
            // Carga completa para inicialización rápida
            $deps = $pdo->query("SELECT id_departamento, nombre FROM departamentos ORDER BY nombre ASC")->fetchAll();
            $provs = $pdo->query("SELECT id_provincia, nombre, id_departamento FROM provincias ORDER BY nombre ASC")->fetchAll();
            $dists = $pdo->query("SELECT id_distrito, nombre, id_provincia, id_departamento FROM distritos ORDER BY nombre ASC")->fetchAll();
            echo json_encode([
                'success' => true,
                'departamentos' => $deps,
                'provincias' => $provs,
                'distritos' => $dists
            ]);
            break;

        default:
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Acción no válida. Acciones disponibles: departamentos, provincias, distritos, todos'
            ]);
            break;
    }
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al consultar la base de datos',
        'error' => $e->getMessage()
    ]);
}
