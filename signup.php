<?php

require_once __DIR__ . '/include/pagina.php';

$pagina = new Pagina();

$css = '<link rel="stylesheet" href="src/output.css">
        </head>
        <body class="min-h-screen bg-[#FAFAFA] flex flex-col">';

$notesLeft = '
  <aside class="hidden lg:block absolute left-4 top-1/2 -translate-y-1/2 space-y-6" aria-hidden="true">
    <div class="relative w-56 bg-[#FFF9C4] border border-[#E5E7EB] rounded-xl p-4 shadow-xl shadow-black/10 rotate-[-2deg]">
      <span class="absolute -top-2 left-1/2 -translate-x-1/2 h-5 w-20 bg-[#E5E7EB] rounded-[2px] rotate-[-3deg] shadow-sm"></span>
      <p class="text-sm text-[#1F2937] font-medium">📝 Consejo</p>
      <p class="mt-1 text-sm text-[#4B5563]">Anota tus contraseñas en un lugar seguro!!.</p>
    </div>
    <div class="relative w-56 bg-[#E0F2FE] border border-[#E5E7EB] rounded-xl p-4 shadow-xl shadow-black/10 rotate-[2deg]">
      <span class="absolute -top-2 left-1/2 -translate-x-1/2 h-5 w-16 bg-[#E5E7EB] rounded-[2px] rotate-[4deg] shadow-sm"></span>
      <p class="text-sm text-[#1F2937] font-medium">🔐 Recomendación</p>
      <p class="mt-1 text-sm text-[#4B5563]">Usá una contraseña segura (8+ caracteres).</p>
    </div>
  </aside>
';

$notesRight = '
  <aside class="hidden lg:block absolute right-4 top-1/2 -translate-y-1/2 space-y-6" aria-hidden="true">
    <div class="relative w-56 bg-[#FDE1E1] border border-[#E5E7EB] rounded-xl p-4 shadow-xl shadow-black/10 rotate-[1deg]">
      <span class="absolute -top-2 left-1/2 -translate-x-1/2 h-5 w-24 bg-[#E5E7EB] rounded-[2px] rotate-[-5deg] shadow-sm"></span>
      <p class="text-sm text-[#1F2937] font-medium">⚠️ Importante</p>
      <p class="mt-1 text-sm text-[#4B5563]">No compartas tus credenciales.</p>
    </div>
    <div class="relative w-56 bg-[#DCFCE7] border border-[#E5E7EB] rounded-xl p-4 shadow-xl shadow-black/10 -rotate-[2deg]">
      <span class="absolute -top-2 left-1/2 -translate-x-1/2 h-5 w-14 bg-[#E5E7EB] rounded-[2px] rotate-[3deg] shadow-sm"></span>
      <p class="text-sm text-[#1F2937] font-medium">✨ Tip</p>
      <p class="mt-1 text-sm text-[#4B5563]">¿Ya tenés cuenta? <a class="underline" href="index.php">Iniciá sesión</a>.</p>
    </div>
  </aside>
';

$body = $pagina->getHeader() . '
<main class="relative flex-1 flex items-center justify-center px-4 py-10">
  ' . $notesLeft . '

  <div class="w-full max-w-md bg-white border border-[#E5E5E5] rounded-2xl shadow-sm p-8">
    <h1 class="text-2xl font-semibold text-[#000000] text-center mb-6">Crear cuenta</h1>

    <form action="validacion/procesoSignUp.php" method="post" id="formulario" class="flex flex-col gap-4" novalidate>
      <div>
        <label for="inputUsuario" class="block text-sm text-[#6B7280] mb-1">Usuario</label>
        <input
          name="usuario"
          id="inputUsuario"
          type="text"
          placeholder="Tu usuario"
          autocomplete="username"
          class="w-full h-11 rounded-md border border-[#D1D5DB] px-4 text-[#2F2F2F] placeholder-[#9CA3AF]
                 focus:outline-none focus:ring-2 focus:ring-[#000000] focus:border-[#000000] transition"
        />
        <p id="error-usuario" class="mt-1 text-sm text-[#EF4444] min-h-[1.25rem]" aria-live="polite"></p>
      </div>

      <div>
        <div class="flex items-center justify-between">
          <label for="password" class="block text-sm text-[#6B7280] mb-1">Contraseña</label>
          <span class="text-xs text-[#6B7280]">Mín. 3 caracteres</span>
        </div>
        <input
          type="password"
          name="password"
          id="password"
          placeholder="********"
          autocomplete="new-password"
          class="w-full h-11 rounded-md border border-[#D1D5DB] px-4 text-[#2F2F2F] placeholder-[#9CA3AF]
                 focus:outline-none focus:ring-2 focus:ring-[#000000] focus:border-[#000000] transition"
        />
        <p id="error-password" class="mt-1 text-sm text-[#EF4444] min-h-[1.25rem]" aria-live="polite"></p>
      </div>

      <div>
        <label for="repeatPassword" class="block text-sm text-[#6B7280] mb-1">Repetí la contraseña</label>
        <input
          type="password"
          name="repeatPassword"
          id="repeatPassword"
          placeholder="********"
          autocomplete="new-password"
          class="w-full h-11 rounded-md border border-[#D1D5DB] px-4 text-[#2F2F2F] placeholder-[#9CA3AF]
                 focus:outline-none focus:ring-2 focus:ring-[#000000] focus:border-[#000000] transition"
        />
        <p id="error-repeat" class="mt-1 text-sm text-[#EF4444] min-h-[1.25rem]" aria-live="polite"></p>
      </div>

      <button
        class="w-full bg-[#111111] text-white rounded-md py-2.5 font-medium hover:bg-[#1F1F1F] active:scale-[.99] transition disabled:opacity-70 disabled:cursor-not-allowed"
        type="submit"
        id="btnSubmit"
      >
        Registrarme
      </button>

      <div id="signup-error" class="min-h-4 text-sm font-medium text-[#EF4444]" aria-live="polite"></div>
      <input type="hidden" name="recaptcha_token" id="recaptcha_token">
      <input type="hidden" name="recaptcha_action" id="recaptcha_action">
      <input type="hidden" name="login" value="form_contacto">
      <div class="text-center">
        <a href="index.php" class="text-sm text-[#2563EB] hover:underline">¿Ya tenés cuenta? Iniciá sesión</a>
      </div>
    </form>
  </div>

  ' . $notesRight . '
</main>';

$pagina->setJS(['js/captchaSignUp.js','js/validacionSignUp.js']);
$pagina->setCSS($css);
$pagina->setBody($body);
echo $pagina->getHTML();
?>
