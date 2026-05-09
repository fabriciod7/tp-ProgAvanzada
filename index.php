<?php

require_once __DIR__ . '/validacion/cargarEnv.php';
require_once __DIR__ . '/include/pagina.php';
session_set_cookie_params([
    'lifetime' => 0,      
    'path' => '/',
    'domain' => '',       
    'secure' => false,     
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!empty($_SESSION['autenticado']) && $_SESSION['autenticado']){
  header('Location: include/bienvenida.php');
}

$pagina = new Pagina();
$header = $pagina->getHeader();



$css = '<link rel="stylesheet" href="src/output.css">
        </head>
        <body class="min-h-screen bg-gradient-to-br from-[#F8FAFC] via-[#F4F4F5] to-[#EEF2FF] text-[#111827] antialiased">
        ';


$notesLeft = '
  <aside class="hidden lg:block absolute left-4 top-1/2 -translate-y-1/2 space-y-6" aria-hidden="true">
    <div class="relative w-56 bg-[#FFF9C4] border border-[#E5E7EB] rounded-xl p-4 shadow-xl shadow-black/10 rotate-[-2deg]">
      <span class="absolute -top-2 left-1/2 -translate-x-1/2 h-5 w-20 bg-[#E5E7EB] rounded-[2px] rotate-[-3deg] shadow-sm"></span>
      <p class="text-sm text-[#1F2937] font-medium">📌 Consejo</p>
      <p class="mt-1 text-sm text-[#4B5563]">No te olvides de anotar tus cosas importantes en <span class="font-semibold">NOTED</span></p>
    </div>
    <!-- Nota 2 -->
    <div class="relative w-56 bg-[#E0F2FE] border border-[#E5E7EB] rounded-xl p-4 shadow-xl shadow-black/10 rotate-[2deg]">
      <span class="absolute -top-2 left-1/2 -translate-x-1/2 h-5 w-16 bg-[#E5E7EB] rounded-[2px] rotate-[4deg] shadow-sm"></span>
      <p class="text-sm text-[#1F2937] font-medium">📝 Recordá</p>
      <p class="mt-1 text-sm text-[#4B5563]">Mínimo 3 caracteres en la contraseña.</p>
    </div>
  </aside>
';

$notesRight = '
  <aside class="hidden lg:block absolute right-4 top-1/2 -translate-y-1/2 space-y-6" aria-hidden="true">
    <div class="relative w-56 bg-[#FDE1E1] border border-[#E5E7EB] rounded-xl p-4 shadow-xl shadow-black/10 rotate-[1deg]">
      <span class="absolute -top-2 left-1/2 -translate-x-1/2 h-5 w-24 bg-[#E5E7EB] rounded-[2px] rotate-[-5deg] shadow-sm"></span>
      <p class="text-sm text-[#1F2937] font-medium">🔒 Seguridad</p>
      <p class="mt-1 text-sm text-[#4B5563]">Protegido con reCAPTCHA.</p>
    </div>
    <div class="relative w-56 bg-[#DCFCE7] border border-[#E5E7EB] rounded-xl p-4 shadow-xl shadow-black/10 -rotate-[2deg]">
      <span class="absolute -top-2 left-1/2 -translate-x-1/2 h-5 w-14 bg-[#E5E7EB] rounded-[2px] rotate-[3deg] shadow-sm"></span>
      <p class="text-sm text-[#1F2937] font-medium">✨ Tip</p>
      <p class="mt-1 text-sm text-[#4B5563]">¿No tenés cuenta? <a href="signup.php" class="underline">Registrate</a>.</p>
    </div>
  </aside>
';


$body = $header . '
<main class="relative min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-10">
  ' . $notesLeft . '
  
  <div class="w-full max-w-md bg-white/95 backdrop-blur-[1px] border border-[#E5E5E5] rounded-2xl shadow-xl shadow-black/5 p-8">
     
    <div class="flex flex-col items-center text-center mb-6">
      <div class="h-12 w-12 rounded-2xl bg-[#111111] text-white grid place-items-center mb-3 shadow-md">
        <span class="text-lg font-semibold">N</span>
      </div>
      <h1 class="text-2xl font-semibold text-[#111111]">Iniciar sesión</h1>
      <p class="text-sm text-[#6B7280] mt-1">Bienvenido de nuevo. Nos alegra verte.</p>
    </div>

    <form action="validacion/procesoLogin.php" method="post" id="formulario" class="flex flex-col gap-5" novalidate>
      <div class="mb-1">
        <label for="inputUsuario" class="block text-sm text-[#6B7280] mb-1">Usuario</label>
        <input
          name="usuario"
          id="inputUsuario"
          type="text"
          placeholder="Tu usuario"
          autocomplete="username"
          class="w-full h-11 rounded-xl border border-[#E5E7EB] bg-white px-4 text-[#111827] placeholder-[#9CA3AF]
                 focus:outline-none focus:ring-4 focus:ring-[#000]/10 focus:border-[#111827] transition"
        />
        <p id="error-usuario" class="mt-1 text-sm text-[#EF4444] min-h-[1.25rem]" aria-live="polite"></p>
      </div>

      <div class="mb-1">
        <div class="flex items-center justify-between">
          <label for="password" class="block text-sm text-[#6B7280] mb-1">Contraseña</label>
          <a href="#" class="text-xs text-[#2563EB] hover:underline">¿Olvidaste tu contraseña?</a>
        </div>
        <div class="relative">
          <input
            type="password"
            name="password"
            id="password"
            placeholder="********"
            autocomplete="current-password"
            class="w-full h-11 rounded-xl border border-[#E5E7EB] bg-white pr-10 px-4 text-[#111827] placeholder-[#9CA3AF]
                   focus:outline-none focus:ring-4 focus:ring-[#000]/10 focus:border-[#111827] transition"
          />
          <button type="button" id="togglePassword"
            class="absolute inset-y-0 right-3 my-auto h-8 w-8 grid place-items-center rounded-md hover:bg-black/5 focus:outline-none"
            aria-label="Mostrar contraseña">
            <svg id="eyeIcon" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"></path><circle cx="12" cy="12" r="3"></circle>
            </svg>
          </button>
        </div>
        <p id="error-password" class="mt-1 text-sm text-[#EF4444] min-h-[1.25rem]" aria-live="polite"></p>
      </div>

      <button
        class="w-full bg-[#111111] text-white rounded-xl py-2.5 font-medium tracking-wide hover:bg-[#1F1F1F] active:scale-[.99] transition disabled:opacity-70 disabled:cursor-not-allowed"
        type="submit" id="btnSubmit">
        Iniciar sesión
      </button>

      <div id="login-error" class="min-h-5 text-sm font-medium text-[#EF4444]" aria-live="polite"></div>
      <input type="hidden" name="recaptcha_token" id="recaptcha_token">
      <input type="hidden" name="recaptcha_action" id="recaptcha_action">
      <input type="hidden" name="login" value="form_contacto">

      <div class="relative my-2">
        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-[#E5E7EB]"></div></div>
        <div class="relative flex justify-center"><span class="bg-white px-3 text-xs text-[#6B7280]">o continúa con</span></div>
      </div>

      <div class="grid grid-cols-1 gap-3">
        <button type="button" class="w-full border border-[#E5E7EB] rounded-xl py-2.5 hover:bg-[#F9FAFB] transition flex items-center justify-center gap-2">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M21.35 11.1H12v2.9h5.35c-.25 1.6-1.9 4.7-5.35 4.7a6.1 6.1 0 1 1 0-12.2 5.3 5.3 0 0 1 3.75 1.45l2-1.95A8.3 8.3 0 1 0 12 20.3c4.8 0 8-3.35 8-8.05 0-.55-.05-1.1-.15-1.65Z"/></svg>
          <span class="text-sm font-medium">Google</span>
        </button>
      </div>

      <div class="text-center mt-4">
        <a href="signup.php" class="text-sm text-[#2563EB] hover:underline">¿No tienes cuenta? ¡Regístrate!</a>
      </div>
    </form>
  </div>

  ' . $notesRight . '

  <p class="absolute bottom-4 inset-x-0 mx-auto w-full max-w-md text-center text-xs text-[#6B7280]">
    Protegido por reCAPTCHA. Se aplican la <a href="#" class="underline">Política de privacidad</a> y las <a href="#" class="underline">Condiciones</a>.
  </p>
</main>';


$pagina->setjs(['js/captcha.js', 'js/validacionLogin.js']);
$pagina->setcss($css);
$pagina->setbody($body);
echo $pagina->getHTML();

?>
