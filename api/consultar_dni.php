<?php
/**
 * Consulta de DNI vía Decolecta / RENIEC API
 * Token Bearer configurado
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

// Obtener el DNI enviado por GET o POST
$dni = $_GET['dni'] ?? $_POST['dni'] ?? '';
$dni = trim($dni);

if (empty($dni)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'El número de DNI es obligatorio'
    ]);
    exit;
}

if (!preg_match('/^[0-9]{8}$/', $dni)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'El DNI debe contener exactamente 8 dígitos numéricos'
    ]);
    exit;
}

$token = getenv('DECOLECTA_API_KEY') ?: 'sk_17095.ZTbV20wBZQAOqXtkQ0LwYMyhRnUJcyNg';
$url = 'https://api.decolecta.com/v1/reniec/dni?numero=' . urlencode($dni);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token,
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Compatibilidad local XAMPP

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

if ($curl_error) {
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Error de conexión con el servicio de consulta RENIEC: ' . $curl_error
    ]);
    exit;
}

$data = json_decode($response, true);

if ($http_code === 200 && is_array($data)) {
    // La API Decolecta puede devolver directamente los datos o bajo una llave 'data'
    $info = isset($data['data']) && is_array($data['data']) ? $data['data'] : $data;

    // Normalizar datos de respuesta
    $apellido_paterno = $info['first_name'] ?? $info['apellido_paterno'] ?? $info['paterno'] ?? '';
    // A veces first_name son nombres, revisamos estructura estándar Decolecta
    // Decolecta suele responder con:
    // { "data": { "numero": "...", "nombres": "...", "apellido_paterno": "...", "apellido_materno": "..." } }
    // o campos en inglés
    $nombres = $info['nombres'] ?? $info['name'] ?? $info['first_name'] ?? '';
    $ap_paterno = $info['apellido_paterno'] ?? $info['first_last_name'] ?? $info['paterno'] ?? '';
    $ap_materno = $info['apellido_materno'] ?? $info['second_last_name'] ?? $info['materno'] ?? '';
    $sexo = $info['sexo'] ?? $info['gender'] ?? '';
    $fecha_nac = $info['fecha_nacimiento'] ?? $info['birth_date'] ?? '';

    echo json_encode([
        'success' => true,
        'data' => [
            'dni' => $dni,
            'nombres' => $nombres,
            'apellido_paterno' => $ap_paterno,
            'apellido_materno' => $ap_materno,
            'sexo' => $sexo,
            'fecha_nacimiento' => $fecha_nac,
            'raw' => $info
        ]
    ]);
} else {
    http_response_code($http_code >= 400 ? $http_code : 404);
    echo json_encode([
        'success' => false,
        'message' => $data['message'] ?? 'No se encontraron datos para el DNI consultado o servicio no disponible',
        'raw_response' => $data
    ]);
}
