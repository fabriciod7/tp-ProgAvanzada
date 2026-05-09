<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

require_once __DIR__ . '/../BaseDatos/usuario.php';
require_once __DIR__ . '/../BaseDatos/gestorUsuarios.php';
require_once __DIR__ . '/../validacion/cargarEnv.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}



$expectedAction = 'signup';
$scoreMin = 0.5;

$secretKey = $_ENV['RECAPTCHA'] ?? '';
if ($secretKey === '') {
    http_response_code(401);
    exit;
}

$token  = (string)($_POST['recaptcha_token']  ?? '');
$action = (string)($_POST['recaptcha_action'] ?? '');


$ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'secret'   => $secretKey,
        'response' => $token,
    ]),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 8,
]);
$resp = curl_exec($ch);
$curlErr = curl_error($ch);
curl_close($ch);

if ($resp === false) {
    echo "Error CURL reCAPTCHA: $curlErr<br>";
} 




if ($resp === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Error reCAPTCHA: ' . $curlErr]);
    exit;
}

$data = json_decode($resp, true) ?: [];
if (
    empty($data['success']) ||
    ($action !== '' && isset($data['action']) && $data['action'] !== $expectedAction) ||
    (isset($data['score']) && $data['score'] < $scoreMin)
) {
    http_response_code(400);
    echo json_encode(['error' => 'reCAPTCHA inválido']);
    exit;
}

$usuario        = trim((string)($_POST['usuario'] ?? ''));
$password       = (string)($_POST['password'] ?? '');
$repeatPassword = (string)($_POST['repeatPassword'] ?? '');

if ($usuario === '' || $password === '' || strlen($password) < 3) {
    http_response_code(400);
    echo json_encode(['error' => 'Datos inválidos']);
    exit;
}
if (trim($password) !== trim($repeatPassword)) {
    http_response_code(400);
    echo json_encode(['error' => 'Las contraseñas no coinciden']);
    exit;
}

try {
    $user   = new Usuario($usuario, $password); 
    $gestor = new GestorUsuarios();
    $gestor->agregarUsuario($user);

    session_regenerate_id(true);
    $_SESSION['autenticado'] = true;
    $_SESSION['usuario']     = $usuario;
    $_SESSION['id']          = (int)$gestor->getId($usuario);

    http_response_code(200);
    echo json_encode(['ok' => true]);
    exit;

} catch (RuntimeException $e) {
    if ($e->getCode() === 409 || stripos($e->getMessage(), 'ya existe') !== false) {
        http_response_code(409);
        echo json_encode(['error' => 'Usuario ya existe']);
    } else {
        error_log('RuntimeException en registro: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Error interno']);
    }
    exit;

} catch (Throwable $e) {
    error_log('Throwable en registro: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Error interno']);
    exit;
}