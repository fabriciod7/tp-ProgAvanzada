<?php

require_once __DIR__ . '/requiere_sesion.php';
require_once __DIR__ . '/pagina.php';
require_once __DIR__ . '/../validacion/cargarEnv.php';
$toast = $_SESSION['toast'] ?? null;

unset($_SESSION['toast']);
$toastJson = $toast ? htmlspecialchars(json_encode($toast), ENT_QUOTES, 'UTF-8') : '';

require __DIR__ . '/mostrarNotas.php';
$hayNotas = (bool)($_SESSION['mostrarNotasTieneDatos'] ?? false);

if ($hayNotas) {
    $seccionNotas = '<div class="w-full max-w-5xl">' . $todasLasNotas . '</div>';
} else {
    $seccionNotas = '<img src="../img/imgMonstruo.webp" alt="Sin notas"
                class="w-40 h-40 mb-6 opacity-90" />

              <p class="text-lg text-[#6B7280]">
                No hay notas
              </p>';
}

$rutaToastrCSS = (string) ($_ENV['LINK_TOASTR_CSS'] ?? '');
$rutaAnimateCSS = (string) ($_ENV['LINK_ANIMATED_CSS'] ?? '');
$pagina = new Pagina();


$css =   '<link rel="stylesheet" href="../src/output.css">
          <link rel="stylesheet" href="' . htmlspecialchars($rutaToastrCSS) . '"> 
          <link rel="stylesheet" href="' . htmlspecialchars($rutaAnimateCSS) . '"/>          
        </head>
        <body class="min-h-screen bg-[#FAFAFA] flex flex-col"'
  .  " data-toast='{$toastJson}'"
  . '>';
$body = $pagina->getHeader() . '
            <main class="flex flex-col items-center justify-center flex-1 px-4 py-16">

              <h1 class="text-3xl font-extrabold text-[#111111] mb-8 text-center">
                Mis notas
              </h1>

              
              <div class="flex gap-4 mb-10">
                <a href="agregarNota.php" class="bg-[#111111] text-white rounded-md py-2 px-6 font-medium hover:bg-[#1F1F1F] transition">
                  Agregar
                </a>
                
              </div>
              
' . $seccionNotas . '
              
            </main>';
$rutaJquery = (string) ($_ENV['LINK_JQUERY'] ?? '');
$rutaToastr = (string) ($_ENV['LINK_TOASTR_JS'] ?? '');
$rutanotificacion = "../js/notificacion.js";
$rutaAcordeon = '../js/notasAcordeon.js';
$pagina->setJS([$rutaJquery, $rutaToastr, $rutanotificacion,$rutaAcordeon]);
$pagina->setBody($body);
$pagina->setCSS($css);
echo $pagina->getHTML();
