<?php
session_start();
require_once __DIR__ . '/pagina.php';
require_once __DIR__ . '/requiere_sesion.php';
require_once __DIR__. '/../validacion/cargarEnv.php';
require __DIR__ . '/mostrar_ultimas_3_notas.php';
$ultimas3NotasHtml=$ultimasTresNotasHtml;
if ($ultimas3NotasHtml === ''){
    $ultimas3NotasHtml ='<div class="flex flex-col items-center justify-center text-center p-6">
            <img src="../img/NoNotas.png" 
                 alt="Sin notas aún" 
                 class="w-40 h-40 mb-4 opacity-80" />
            <p class="text-lg text-gray-600 font-medium">
                No tenés notas actualmente.
            </p>
            <p class="text-sm text-gray-500 mt-1">
                ¡Agregá tu primera nota para comenzar <a href = "agregarNota.php" class="text-blue-500">aqui</a>!
            </p>
        </div>
    ';
}


$usuario = htmlspecialchars((string)$_SESSION['usuario'], ENT_QUOTES, 'UTF-8');

$page = new Pagina();
$header = $page->getHeader();


// CONSIGUE EL ARRAY DE 'TOAST' QUE TIENE LA DATA PARA MOSTRAR EL MENSAJE
$toast = $_SESSION['toast'] ?? null;

unset($_SESSION['toast']); // LO UNSETEA PARA QUE DSP NO APAREZCA LA NOTIFICACION CADA VEZ Q ENTRAS A BIENVENIDA
$toastJson = $toast ? htmlspecialchars(json_encode($toast), ENT_QUOTES, 'UTF-8') : '';

// CONSEGUIMOS LAS URL DE TOASTR.MIN.CSS Y ANIMATE.MIN.CSS A TRAVES DE ENV
$rutaToastrCSS = (string) $_ENV['LINK_TOASTR_CSS'] ?? '';
$rutaAnimateCSS = (string) $_ENV['LINK_ANIMATED_CSS'] ?? '';

$css =   '<link rel="stylesheet" href="../src/output.css">
          <link rel="stylesheet" href="'. htmlspecialchars($rutaToastrCSS) .'"> 
          <link rel="stylesheet" href="'. htmlspecialchars($rutaAnimateCSS) . '"/>          
        </head>
        <body class="min-h-screen bg-[#FAFAFA] flex flex-col"'
    .  " data-toast='{$toastJson}'"
    . '>';

$body =  $header . '

                <main class="flex flex-col items-center justify-center flex-1 px-4 py-16">
                    <img src="../img/MonstruoSaludando.webp" 
                        alt="Mascota NOTED saludando" 
                        class="w-70 h-70 mb-6" />
                    <h1 class="text-3xl font-extrabold text-[#111111] mb-10 text-center">
                        ¡Bienvenido ' . $usuario . '!
                    </h1>
                   <div class="bg-white rounded-2xl shadow-md p-6 flex flex-col items-center gap-4">
  
                        <div class="flex items-center gap-2">
                          <img src="../img/reloj.webp" alt="Notas recientes" class="w-6 h-6">
                          <h2 class="text-2xl font-semibold text-gray-700">Notas recientes</h2>
                        </div>

                       <div class="bg-white">
                       '.$ultimas3NotasHtml.'
                       </div>

                    </div>
                </main>';

// CONSEGUIMOS EL LINK DE JQUERY Y DE TOASTR A TRAVES DE ENV
$rutaJquery = (string) $_ENV['LINK_JQUERY'] ?? ''; 
$rutaToastr = (string) $_ENV['LINK_TOASTR_JS'] ?? ''; 
$rutanotificacion = "../js/notificacion.js";


$page->setCSS($css);
$page->setBody($body);

$page->setJS([$rutaJquery, $rutaToastr, $rutanotificacion]);
echo $page->getHTML();
