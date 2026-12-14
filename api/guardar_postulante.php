<?php
/**
 * API para registrar postulante CNA AACD
 * Valida tamaño de foto (10 KB a 50 KB), almacena en uploads/ y guarda en la base de datos
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido. Use POST.']);
    exit;
}

// 1. Validar subida de foto
if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    $errorMsg = 'Debe adjuntar una fotografía del postulante.';
    if (isset($_FILES['foto'])) {
        switch ($_FILES['foto']['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $errorMsg = 'La fotografía excede el tamaño máximo permitido por el servidor.';
                break;
            case UPLOAD_ERR_NO_FILE:
                $errorMsg = 'No se seleccionó ningún archivo de foto.';
                break;
            default:
                $errorMsg = 'Error al subir la fotografía (código ' . $_FILES['foto']['error'] . ').';
        }
    }
    echo json_encode(['success' => false, 'message' => $errorMsg]);
    exit;
}

$foto = $_FILES['foto'];
$pesoBytes = $foto['size'];
$pesoMin = 10 * 1024; // 10 KB
$pesoMax = 50 * 1024; // 50 KB

if ($pesoBytes < $pesoMin || $pesoBytes > $pesoMax) {
    http_response_code(400);
    $pesoKb = round($pesoBytes / 1024, 2);
    echo json_encode([
        'success' => false,
        'message' => "El peso de la fotografía debe estar estrictamente entre 10 KB y 50 KB. El archivo actual pesa {$pesoKb} KB."
    ]);
    exit;
}

// Validar tipo de imagen permitido
$allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $foto['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedMimes)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Formato de imagen inválido. Solo se admiten imágenes JPG, JPEG o PNG.'
    ]);
    exit;
}

// 2. Extraer y limpiar campos
$dni = trim($_POST['dni'] ?? '');
if (!preg_match('/^[0-9]{8}$/', $dni)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'DNI inválido. Debe contener 8 dígitos numéricos.']);
    exit;
}

// Verificar si el DNI ya fue registrado
$stmtCheck = $pdo->prepare("SELECT id FROM postulantes_cna WHERE dni = ?");
$stmtCheck->execute([$dni]);
if ($stmtCheck->fetch()) {
    http_response_code(409);
    echo json_encode(['success' => false, 'message' => 'El DNI ' . $dni . ' ya se encuentra registrado como postulante.']);
    exit;
}

$proceso = trim($_POST['proceso'] ?? 'ADMISION 2026-I');
$modalidad = trim($_POST['modalidad'] ?? 'ORDINARIO');
$primera_opcion = trim($_POST['primera_opcion'] ?? '');
$segunda_opcion = trim($_POST['segunda_opcion'] ?? '');
$turno = trim($_POST['turno'] ?? 'DIURNO');

$apellido_paterno = mb_strtoupper(trim($_POST['apellido_paterno'] ?? ''), 'UTF-8');
$apellido_materno = mb_strtoupper(trim($_POST['apellido_materno'] ?? ''), 'UTF-8');
$nombres = mb_strtoupper(trim($_POST['nombres'] ?? ''), 'UTF-8');
$sexo = trim($_POST['sexo'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$estado_civil = trim($_POST['estado_civil'] ?? 'SOLTERO(A)');
$discapacidad = trim($_POST['discapacidad'] ?? 'NO');
$lengua_materna = trim($_POST['lengua_materna'] ?? 'CASTELLANO');
$trabaja = trim($_POST['trabaja'] ?? 'NO');
$ocupacion = trim($_POST['ocupacion'] ?? '');
$fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
$edad = intval($_POST['edad'] ?? 0);
$nacionalidad = trim($_POST['nacionalidad'] ?? 'PERUANA');

$ubigeo_nacimiento = trim($_POST['ubigeo_nacimiento'] ?? '');
$lugar_nacimiento = trim($_POST['lugar_nacimiento'] ?? '');
$direccion = trim($_POST['direccion'] ?? '');
$referencia = trim($_POST['referencia'] ?? '');
$ubigeo_domicilio = trim($_POST['ubigeo_domicilio'] ?? '');
$ubigeo_colegio = trim($_POST['ubigeo_colegio'] ?? '');
$nombre_colegio = trim($_POST['nombre_colegio'] ?? '');
$anio_egreso = intval($_POST['anio_egreso'] ?? date('Y'));
$observaciones = trim($_POST['observaciones'] ?? '');

// Validaciones básicas de obligatoriedad
if (empty($primera_opcion) || empty($apellido_paterno) || empty($apellido_materno) || empty($nombres) || empty($fecha_nacimiento) || empty($ubigeo_domicilio) || empty($nombre_colegio)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Faltan completar campos obligatorios del postulante.']);
    exit;
}

// 3. Guardar archivo en carpeta uploads/
$extension = pathinfo($foto['name'], PATHINFO_EXTENSION);
if (empty($extension)) {
    $extension = ($mimeType === 'image/png') ? 'png' : 'jpg';
}
$nombreArchivo = 'foto_' . $dni . '_' . time() . '.' . $extension;
$rutaUploads = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';

if (!is_dir($rutaUploads)) {
    mkdir($rutaUploads, 0777, true);
}

$rutaDestinoFisica = $rutaUploads . DIRECTORY_SEPARATOR . $nombreArchivo;
$rutaRelativaBD = 'uploads/' . $nombreArchivo;

if (!move_uploaded_file($foto['tmp_name'], $rutaDestinoFisica)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error al guardar la fotografía en el servidor.']);
    exit;
}

// 4. Generar código de postulante único (Ej: CNA2026-00001)
$codigo = 'CNA' . date('Y') . '-' . str_pad($dni, 8, '0', STR_PAD_LEFT);

// 5. Inserción en la base de datos
try {
    $sql = "INSERT INTO postulantes_cna (
        codigo, proceso, modalidad, primera_opcion, segunda_opcion, turno, foto_ruta,
        dni, apellido_paterno, apellido_materno, nombres, sexo, correo, telefono,
        estado_civil, discapacidad, lengua_materna, trabaja, ocupacion,
        fecha_nacimiento, edad, nacionalidad, ubigeo_nacimiento, lugar_nacimiento,
        direccion, referencia, ubigeo_domicilio, ubigeo_colegio, nombre_colegio,
        anio_egreso, observaciones
    ) VALUES (
        :codigo, :proceso, :modalidad, :primera_opcion, :segunda_opcion, :turno, :foto_ruta,
        :dni, :apellido_paterno, :apellido_materno, :nombres, :sexo, :correo, :telefono,
        :estado_civil, :discapacidad, :lengua_materna, :trabaja, :ocupacion,
        :fecha_nacimiento, :edad, :nacionalidad, :ubigeo_nacimiento, :lugar_nacimiento,
        :direccion, :referencia, :ubigeo_domicilio, :ubigeo_colegio, :nombre_colegio,
        :anio_egreso, :observaciones
    )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':codigo'            => $codigo,
        ':proceso'           => $proceso,
        ':modalidad'         => $modalidad,
        ':primera_opcion'    => $primera_opcion,
        ':segunda_opcion'    => $segunda_opcion ?: null,
        ':turno'             => $turno,
        ':foto_ruta'         => $rutaRelativaBD,
        ':dni'               => $dni,
        ':apellido_paterno'  => $apellido_paterno,
        ':apellido_materno'  => $apellido_materno,
        ':nombres'           => $nombres,
        ':sexo'              => $sexo,
        ':correo'            => $correo,
        ':telefono'          => $telefono,
        ':estado_civil'      => $estado_civil,
        ':discapacidad'      => $discapacidad,
        ':lengua_materna'    => $lengua_materna,
        ':trabaja'           => $trabaja,
        ':ocupacion'         => $ocupacion ?: null,
        ':fecha_nacimiento'  => $fecha_nacimiento,
        ':edad'              => $edad,
        ':nacionalidad'      => $nacionalidad,
        ':ubigeo_nacimiento' => $ubigeo_nacimiento ?: null,
        ':lugar_nacimiento'  => $lugar_nacimiento ?: null,
        ':direccion'         => $direccion,
        ':referencia'        => $referencia ?: null,
        ':ubigeo_domicilio'  => $ubigeo_domicilio,
        ':ubigeo_colegio'    => $ubigeo_colegio,
        ':nombre_colegio'    => $nombre_colegio,
        ':anio_egreso'       => $anio_egreso,
        ':observaciones'     => $observaciones ?: null
    ]);

    $idInsertado = $pdo->lastInsertId();

    echo json_encode([
        'success' => true,
        'message' => 'Postulante registrado satisfactoriamente.',
        'data' => [
            'id' => $idInsertado,
            'codigo' => $codigo,
            'dni' => $dni,
            'nombres_completos' => "{$nombres} {$apellido_paterno} {$apellido_materno}",
            'primera_opcion' => $primera_opcion,
            'foto' => $rutaRelativaBD
        ]
    ]);
} catch (\PDOException $e) {
    // Si falla la inserción, eliminar el archivo subido para no dejar huérfanos
    if (file_exists($rutaDestinoFisica)) {
        unlink($rutaDestinoFisica);
    }

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error al registrar el postulante en la base de datos.',
        'error' => $e->getMessage()
    ]);
}
