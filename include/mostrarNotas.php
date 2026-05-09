<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

$usuarioId = (int)($_SESSION['id'] ?? 0);
if ($usuarioId <= 0) {
  $todasLasNotas = '';
  return;
}

require_once dirname(__DIR__) . '/BaseDatos/gestorNotas.php';
$gestor = new GestorNotas();

$esc = static fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$notas = $gestor->getAll($usuarioId) ?? [];
$_SESSION['mostrarNotasTieneDatos'] = !empty($notas);

if (empty($notas)) {
  $todasLasNotas = '';
  return;
}

$hayUltimoUso = true;

function esColorOscuro(string $hex): bool
{
  $hex = ltrim($hex, '#');
  if (strlen($hex) === 3) {
    $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
  }
  if (strlen($hex) !== 6) return false;
  $r = hexdec(substr($hex, 0, 2));
  $g = hexdec(substr($hex, 2, 2));
  $b = hexdec(substr($hex, 4, 2));
  $luminancia = (0.299 * $r + 0.587 * $g + 0.114 * $b);
  return $luminancia < 128;
}

$cards = [];
foreach ($notas as $r) {
  $titulo      = $esc($r['Titulo'] ?? '');
  $rawColor    = (string)($r['Color'] ?? '#ffffff');
  $colorSeguro = preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $rawColor) ? $rawColor : '#ffffff';
  $colorAttr   = $esc($colorSeguro);

  $textoClase = esColorOscuro($colorSeguro) ? 'text-white' : 'text-gray-900';
  $textoSuave = esColorOscuro($colorSeguro) ? 'text-gray-100' : 'text-gray-700';

  $fechayhora  = $esc($r['Fechayhora'] ?? '');
  $ultimoUso   = $esc($r['UltimoUso'] ?? '');
  $descripcion = $esc($r['Descripcion'] ?? '');
  $idNota      = (int)($r['ID'] ?? 0);

  $hrefModificar = 'modificarNotaVista.php?' . http_build_query(['id' => $idNota]);
  $hrefModificarEsc = $esc($hrefModificar);

  $cards[] = '
<article
  class="note-card relative rounded-[12px] p-[18px] border border-[#e5e7eb]
         shadow-[0_4px_12px_rgba(0,0,0,0.08)]
         transition-[transform,box-shadow] duration-200 ease-linear
         overflow-visible cursor-pointer min-h-[150px]
         hover:-translate-y-[3px]
         hover:shadow-[0_8px_18px_rgba(0,0,0,0.15)]
         after:content-[\'\'] after:absolute after:inset-0 after:pointer-events-none
         after:bg-[linear-gradient(135deg,rgba(255,255,255,0)_40%,rgba(255,255,255,.2))]
         after:opacity-0 hover:after:opacity-100 after:transition-opacity after:duration-300
         flex flex-col justify-between"
  style="background:' . $colorAttr . '"
  role="button" tabindex="0" aria-expanded="false"
  data-note-id="' . $idNota . '" data-collapsed-height="100">

  <div>
    <h4 class="note-title text-[1.1rem] font-bold mb-[10px] leading-[1.3] ' . $textoClase . ' 
       overflow-hidden text-ellipsis whitespace-nowrap transition-all duration-300">
      ' . $titulo . '
    </h4>

    <div class="flex items-center gap-[10px] text-[.8rem] mb-[12px] ' . $textoSuave . '">
      <span>Creada: ' . $fechayhora . '</span>
    </div>

    ' . (
    $hayUltimoUso && $ultimoUso !== ''
    ? '<div class="text-[.75rem] opacity-70 mb-2 ' . $textoSuave . '">Último uso: ' . $ultimoUso . '</div>'
    : ''
  ) . '

    <div class="nota-desc text-[.9rem] leading-[1.4] whitespace-pre-wrap ' . $textoSuave . '
                overflow-hidden text-ellipsis transition-[max-height] duration-300 ease-in-out"
         style="max-height:100px;">' . $descripcion . '</div>
  </div>

  <div class="flex justify-end gap-3 mt-4">
    <a href="' . $hrefModificarEsc . '"
       class="text-sm font-medium rounded-md px-3 py-1.5
              bg-[#111111] text-white hover:bg-[#1F1F1F]
              transition duration-200">
      Modificar
    </a>

    <form method="post" action="quitarNota.php" class="inline-block m-0 p-0">
      <input type="hidden" name="nota_id" value="' . $idNota . '">
      <button type="submit"
              
              class="text-sm font-medium rounded-md px-3 py-1.5
                     bg-red-600 text-white hover:bg-red-700
                     transition duration-200 cursor-pointer">
        Quitar
      </button>
    </form>
  </div>

</article>';
}

$todasLasNotas = '
<div class="grid [grid-template-columns:repeat(auto-fill,minmax(280px,1fr))] gap-[20px] py-[24px] mb-[30px]">
  ' . implode("\n", $cards) . '
</div>';
