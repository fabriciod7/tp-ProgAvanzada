<?php
require_once __DIR__ . '/pagina.php';
require_once __DIR__ . '/requiere_sesion.php';

$usuarioRaw = (string)($_SESSION['usuario'] ?? '');
$inicialRaw = strtoupper(substr($usuarioRaw, 0, 1));
$inicialRaw = $inicialRaw !== '' ? $inicialRaw : '?';

$usuario = htmlspecialchars($usuarioRaw, ENT_QUOTES, 'UTF-8');
$inicial = htmlspecialchars($inicialRaw, ENT_QUOTES, 'UTF-8');

$pagina = new Pagina();
$css =      '<link rel="stylesheet" href="../src/output.css">
            </head>
            <body class="min-h-screen bg-[#FAFAFA] flex flex-col">';
$body = $pagina->getHeader() . '
                <main class="flex flex-col items-center justify-center flex-1 px-4 py-16">

                  <div class="w-24 h-24 rounded-full bg-[#111111] text-white flex items-center justify-center text-3xl font-bold mb-6">
                      ' . $inicial . ' 
                  </div>

                  <div class="w-full max-w-md bg-white border border-[#E5E5E5] rounded-2xl shadow-sm p-8
                              hover:shadow-md hover:border-[#D1D5DB] transition animate-fadeIn">
                    <h2 class="text-xl font-semibold text-[#111111] mb-4">Información del perfil</h2>

                    <table class="w-full">
                      <tbody>
                        <tr>
                          <th class="text-left font-bold text-[#111111] py-2 pr-8 w-32">Usuario</th>
                          <td class="text-right text-[#2F2F2F] py-2">
                            ' . $usuario . '
                          </td>
                        </tr>
                        <tr>
                          <th class="text-left font-bold text-[#111111] py-2 pr-8 w-32">Contraseña</th>
                          <td class="text-right text-[#2F2F2F] py-2">
                            ******** 
                          </td>
                        </tr>
                      </tbody>
                    </table>
                    <div class="flex justify-end mt-6">
                        <a href="../include/logout.php" 
                           class="text-sx text-red-500 hover:underline">
                           Cerrar sesión
                        </a>
                    </div>
                  </div>
                </main>';
$pagina->setBody($body);
$pagina->setJS('/js/validacion.js');
$pagina->setCSS($css);
echo  $pagina->getHTML();
