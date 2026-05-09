<?php
    require_once __DIR__ . '/requiere_sesion.php';
    require_once __DIR__ . '/pagina.php';

    $pagina = new Pagina();

$css = '<link rel="stylesheet" href="../src/output.css">
        </head>
        <body class="min-h-screen bg-[#FAFAFA] flex flex-col">';

$body = $pagina->getHeader() . '
<main class="flex-1 flex items-center justify-center px-4">
  <div class="w-full max-w-lg bg-white border border-[#E5E5E5] rounded-2xl shadow-sm p-8">
    <h1 class="text-2xl font-semibold text-[#000000] text-center mb-6">Agregar Nota</h1>

    <form id="formAddNotas" action="procesarNota.php" method="post" class="flex flex-col gap-5">

      <div>
        <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">Título</label>
        <input type="text" id="titulo" maxlength="50" name="titulo" 
               class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
               placeholder="Escribí el título de tu nota" required>
      </div>

      <div>
        <label for="cuerpo" class="block text-sm font-medium text-gray-700 mb-1">Contenido</label>
        <textarea id="cuerpo" name="cuerpo" rows="5" maxlength="500"
                  class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                  placeholder="Escribí el contenido de tu nota..." required></textarea>
      </div>

      <div>
        <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Color de la nota</label>
        <input type="color" id="color" name="color" value="#FDF6B2"
               class="w-16 h-10 cursor-pointer border border-gray-300 rounded-lg">
      </div>

      <button type="submit" 
              class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
        Guardar Nota
      </button>
    </form>
  </div>
</main>';
$pagina->setJS('../js/notaValidacion.js');
$pagina->setCSS($css);
$pagina->setBody($body);
echo $pagina->getHTML();
?>