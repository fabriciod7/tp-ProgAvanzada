<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
    header('Location: /index.php');
    exit;
}



class Pagina
{
    private $body;
    private $head;
    private $js = '';
    private $headerLogin;
    private $headerPostLogin;
    private $footer;
    private $css;

    public function __construct()
    {
        $this->setHead();
        $this->setFooter();
        // $this->setHeaderLogin();
        // $this->setHeaderPostLogin();
    }
    public function setBody($body) : void
    {
        $this->body = $body;
    }

    private function setFooter() : void
    {
        $this->footer =
            '<footer class="w-full bg-[#111111] text-white mt-12">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center py-6 px-6 gap-4">
              <div class="text-lg font-semibold">NOTED</div>
              <p class="text-sm text-[#E5E5E5]">&copy; 2025 NOTED. Todos los derechos reservados.</p>
            </div>
        </footer>';
    }

    public function getHeader() : string
    {

        if (empty($_SESSION['autenticado']) || !$_SESSION['autenticado']) { // No  esta logeado
            return '<header class="w-full bg-white border-b border-[#E5E5E5]">
                        <div class="max-w-6xl mx-auto flex justify-between items-center py-4 px-6">
                            <div class="text-2xl font-bold text-[#111111]">NOTED</div>
                        </div>
                    </header>';
        } else{ 
             return '<header class="w-full bg-white border-b border-[#E5E5E5]">
                        <div class="max-w-6xl mx-auto flex justify-between items-center py-4 px-6">
                            <a href="../include/bienvenida.php" 
                                class="text-2xl font-bold text-[#111111] hover:text-[#2563EB] transition">
                                NOTED
                            </a>

                            <nav class="flex gap-8 text-xl font-medium">
                                <a href="../include/perfil.php" class="text-[#2F2F2F] hover:text-[#111111] transition">Mi perfil</a>
                                <a href="../include/paginaNotas.php" class="text-[#2F2F2F] hover:text-[#111111] transition">Mis notas</a>
                                <a href="../include/logout.php" class="text-red-500 hover:text-red-600 transition">Cerrar sesión</a>
                            </nav>
                        </div>
                    </header>';
        }
        
    }

    private function setHead() : void
    {
        $this->head =
            '<!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>NOTED</title>
                <link rel="icon" type="image/png" href="/img/NotedLogo.webp">';
    }

    public function setJS($rutas) : void
    {
        $scripts = '';
        if (is_array($rutas)) {
            foreach ($rutas as $ruta) {
                $scripts .= '<script src="' . $ruta . '"></script>' . PHP_EOL;
            }
        } elseif (is_string($rutas) && $rutas !== '') {
            $scripts = '<script src="' . $rutas . '"></script>' . PHP_EOL;
        }
        $this->js = $scripts . '</body>' . PHP_EOL . '</html>';
    }
    public function setCSS($llegada) : void 
    {
        $this->css = $llegada;
    }
    public function getHTML() : string
    {
        $HTMLgetHTML =  $this->head . $this->css . $this->body . $this->footer .  $this->js;
        return $HTMLgetHTML;
    }
}
