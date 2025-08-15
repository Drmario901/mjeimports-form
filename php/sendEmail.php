<?php
// CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

require __DIR__ . '/../vendor/autoload.php';
Dotenv\Dotenv::createImmutable(__DIR__ . '/../')->load();

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['error' => 'JSON inválido']);
    exit;
}

$errors = [];

$nombre = isset($data['nombre']) ? htmlspecialchars($data['nombre']) : '';
$apellido = isset($data['apellido']) ? htmlspecialchars($data['apellido']) : '';
$categorias = isset($data['categorias']) ? $data['categorias'] : [];
$marcasEspecificas = isset($data['marcasEspecificas']) ? $data['marcasEspecificas'] : [];
$metodosPago = isset($data['metodosPago']) ? $data['metodosPago'] : [];
$comentarios = isset($data['comentarios']) ? htmlspecialchars($data['comentarios']) : '';

if (!$nombre) $errors[] = 'El nombre es obligatorio.';
if (!$apellido) $errors[] = 'El apellido es obligatorio.';
if (empty($categorias)) $errors[] = 'Debe seleccionar al menos una categoría.';
if (empty($metodosPago)) $errors[] = 'Debe seleccionar al menos un método de pago.';

if ($errors) {
    http_response_code(400);
    echo json_encode(['errors' => $errors]);
    exit;
}

try {
    ob_start();
    include __DIR__ . '/templates/newMessage.php';
    $html = ob_get_clean();

    Resend::client($_ENV['RESEND_API_KEY'])->emails->send([
        'from' => 'Formulario <formulario@mail.mjeimports.store>',
        'to' => ['mjeimports33@gmail.com'],
        'subject' => 'Nueva encuesta de formulario web - MJE Imports',
        'html' => $html,
    ]);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
