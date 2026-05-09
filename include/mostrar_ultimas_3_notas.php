<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$usuarioId = (int)($_SESSION['id'] ?? 0);
if ($usuarioId <= 0) {
    $ultimasTresNotasHtml = '';
    return;
}

require_once dirname(__DIR__) . '/BaseDatos/gestorNotas.php';
$gestor = new GestorNotas();

$esc = static fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');

$notas = $gestor->getUltimasNotas($usuarioId, 3) ?? [];
$_SESSION['ultimasNotasTieneDatos'] = !empty($notas);

if (!$notas) {
    $ultimasTresNotasHtml = '';
    
} else{



    $esHexValido = static function (string $color): string {
        return preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $color) ? $color : '#ffffff';
    };

    $esColorOscuro = static function (string $hex): bool {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (strlen($hex) !== 6) {
            return false;
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $luminancia = 0.299 * $r + 0.587 * $g + 0.114 * $b;
        return $luminancia < 128;
    };

    $cards = [];
    foreach ($notas as $nota) {
        $titulo        = $esc($nota['Titulo'] ?? '');
        $descripcion   = $esc($nota['Descripcion'] ?? '');
        $colorSeguro   = $esHexValido((string)($nota['Color'] ?? '#ffffff'));
        $colorAttr     = $esc($colorSeguro);
        $textoPrincipal = $esColorOscuro($colorSeguro) ? 'text-white' : 'text-gray-900';
        $textoSecundario = $esColorOscuro($colorSeguro) ? 'text-gray-100' : 'text-gray-700';
        $fecha         = $esc($nota['Fechayhora'] ?? '');
        $ultimoUso     = $esc($nota['UltimoUso'] ?? '');

        $cards[] = '
        <article
          class="relative w-[280px] sm:w-[300px] lg:w-[320px] flex-none
                 rounded-[12px] p-[18px] border border-[#e5e7eb]
                 shadow-[0_4px_12px_rgba(0,0,0,0.08)]
                 transition-[transform,box-shadow] duration-200 ease-linear
                 overflow-hidden cursor-pointer min-h-[150px]
                 hover:-translate-y-[3px]
                 hover:shadow-[0_8px_18px_rgba(0,0,0,0.15)]
                 after:content-[\'\'] after:absolute after:inset-0 after:pointer-events-none
                 after:bg-[linear-gradient(135deg,rgba(255,255,255,0)_40%,rgba(255,255,255,.2))]"
          style="background:' . $colorAttr . ';">
            
          <h4 class="text-[1.1rem] font-bold mb-[10px] leading-[1.3] ' . $textoPrincipal . ' break-words">
            ' . $titulo . '
          </h4>
            
          <div class="flex items-center gap-[10px] text-[.8rem] mb-[12px] ' . $textoSecundario . '">
            <span>Creada: ' . $fecha . '</span>
          </div>
            
          ' . (
            $ultimoUso !== ''
            ? '<div class="text-[.75rem] opacity-70 mb-2 ' . $textoSecundario . '">Último uso: ' . $ultimoUso . '</div>'
            : ''
          ) . '
            
          <div class="text-[.9rem] leading-[1.4] whitespace-pre-wrap ' . $textoSecundario . ' break-words
                      max-h-[100px] overflow-hidden"
               style="word-break: break-word; overflow-wrap: anywhere;">
            ' . $descripcion . '
          </div>
        </article>';
    }


    $ultimasTresNotasHtml = '
    <div class="flex gap-[20px] py-[24px] mb-[30px] w-full overflow-x-auto">
      ' . implode("\n", $cards) . '
    </div>';
}
?>