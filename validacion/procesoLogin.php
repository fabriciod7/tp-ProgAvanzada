<?php
require_once dirname(__DIR__) . '/BaseDatos/usuario.php';
require_once dirname(__DIR__) . '/BaseDatos/gestorUsuarios.php';
require_once __DIR__ . "/cargarEnv.php";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$expectedAction = 'login';
$scoreMin = 0.5;

$secretKey = $_ENV["RECAPTCHA"] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$usuario = trim((string)($_POST['usuario'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$token    = (string)($_POST['recaptcha_token'] ?? '');
$action   = (string)($_POST['recaptcha_action'] ?? '');
$recaptchaOk = false;

if ($secretKey === '') {
    
    exit;
} else {
    $ch = curl_init('https://www.google.com/recaptcha/api/siteverify'); // crea un objeto que apunta a esa direccion 
    curl_setopt_array($ch, [ // crea un array de opciones
        CURLOPT_POST => true, // que sea un metodo POST la peticion
        CURLOPT_POSTFIELDS => http_build_query([ // arma un string que va en la url para que devuelva un resultado
            'secret'   => $secretKey,
            'response' => $token,
        ]),
        CURLOPT_RETURNTRANSFER => true, // esto se pone en true pq x defecto es false  y si es asi imprime lo q devuelve x pantalla como un echo
        CURLOPT_TIMEOUT => 6, // esto es cuanto puede demorar la funcion
    ]);
    $resp = curl_exec($ch); // manda a https://www.google.com/recaptcha/api/siteverify toda la data
    $curlErr = curl_error($ch); // recibe un string con el error en caso de q no haya ninguno devuelve ""
    curl_close($ch); // es como q hace delete al puntero ch entonces no se puede usar mas

    if ($resp === false) { // el curl exec devuelve false si hubo algun error
        echo 'No se pudo verificar reCAPTCHA';
        if ($curlErr) {
            error_log('reCAPTCHA CURL error: ' . $curlErr); // imprime el error
        }
        exit;
    }

    $data = json_decode($resp, true) ?: []; // esto es que decodofica el json en un array
    if (($data['success'] ?? false) && ($data['action'] ?? '') === $expectedAction && ($data['score'] ?? 0) >= $scoreMin) {
        $recaptchaOk = true;
    } else {
        echo 'Validacion reCAPTCHA fallida';
        exit;
    }
}
$user = new Usuario($usuario, $password);
$gestorUsuario = new GestorUsuarios();
if (($recaptchaOk && $gestorUsuario->verificarCredenciales($user)))  {
    session_regenerate_id(true);
    $_SESSION['autenticado'] = true;
    $_SESSION['usuario'] = $usuario;
    $_SESSION['id'] = (int)$gestorUsuario->getId($usuario);
    $_SESSION['toast'] = [
      'type'  => 'success',
      'title' => '¡Bienvenido!',
      'msg'   => 'Inicio de sesión exitoso'
    ];
    http_response_code(200);
    exit;
}

session_unset();
http_response_code(401);
exit;
?>
