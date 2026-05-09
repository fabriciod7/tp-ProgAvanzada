<?php
require_once __DIR__ . '/requiere_sesion.php';
require_once dirname(__DIR__) . '/BaseDatos/nota.php';
require_once dirname(__DIR__) . '/BaseDatos/gestorNotas.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$tituloNota = trim((string)($_POST['titulo'] ?? ''));
$cuerpoNota = trim((string)($_POST['cuerpo'] ?? ''));
$colorNota  = trim((string)($_POST['color']  ?? ''));

if ($tituloNota === '' || $cuerpoNota === '' || $colorNota === '') {
    http_response_code(400);
    $_SESSION['toast'] = [
        'type'  => 'error',
        'title' => 'Faltan datos',
        'msg'   => 'Título, cuerpo y color son obligatorios.'
    ];
    header('Location: paginaNotas.php');
    exit;
}

if (!isset($_SESSION['id']) || !ctype_digit((string)$_SESSION['id'])) {
    http_response_code(401);
    $_SESSION['toast'] = [
        'type'  => 'error',
        'title' => 'Sesión inválida',
        'msg'   => 'No se encontró un usuario válido en la sesión.'
    ];
    header('Location: paginaNotas.php');
    exit;
}
$idUsuario = (int)$_SESSION['id'];

$fechaHora = date('Y-m-d H:i:s');

$nota = new Nota($cuerpoNota, $tituloNota, $colorNota, $fechaHora);

try {
    $gestorNotas = new GestorNotas();
    $gestorNotas->agregarNota($nota, $idUsuario);

    $_SESSION['toast'] = [
        'type'  => 'success',
        'title' => '¡Nota agregada con éxito!',
        'msg'   => 'Se agregó la nota.'
    ];
    header('Location: paginaNotas.php');
    exit;
} catch (Throwable $e) {
    error_log('Error al agregar nota: ' . $e->getMessage());
    http_response_code(500);
    $_SESSION['toast'] = [
        'type'  => 'error',
        'title' => 'Error interno',
        'msg'   => 'No se pudo guardar la nota. Intenta nuevamente.'
    ];
    header('Location: paginaNotas.php');
    exit;
}
