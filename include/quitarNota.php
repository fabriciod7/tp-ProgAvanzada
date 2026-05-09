<?php

require_once __DIR__ . '/requiere_sesion.php';
require_once dirname(__DIR__) . '/BaseDatos/gestorNotas.php';

$usuarioId = (int)($_SESSION['id'] ?? 0);
$gestor = new GestorNotas();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $notaId = (int)($_POST['nota_id'] ?? 0);
    //si existe el id del usuario y de la nota=> elimina
    if ($notaId > 0 && $gestor->getNota_Especifica( $notaId, $usuarioId) !== null) {
        $resp = $gestor->eliminarNota($notaId, $usuarioId);
        
        if($resp){
            $_SESSION['toast'] = [
                'type'=> 'success',
                'title'=>'Nota eliminada',
                'msg'=>'La nota se elimino correctamente'
            ];
        }
        else {
            $_SESSION['toast']=[
                'type'=> 'error',
                'title'=>'Error',
                'msg'=>'La nota NO se elimino, intente nuevamente'
            ];
            }
        
        }
        

    header('Location: paginaNotas.php');
    exit;
}
