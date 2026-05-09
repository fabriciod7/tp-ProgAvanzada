<?php
require_once __DIR__ . '/requiere_sesion.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: paginaNotas.php');
    exit;
}


$nuevoTitulo = (string)($_POST['titulo'] ?? '');
$nuevaDescripcion = (string)($_POST['cuerpo'] ?? '');
$nuevoColor = (string)($_POST['color'] ?? '');
$idNota = (int)($_POST['id'] ?? 0);
if ($nuevoColor === '' || $nuevaDescripcion === '' || $nuevoTitulo === '' || $idNota === 0){
    header('Location: paginaNotas.php');
    exit;
}
$idUser =(int)($_SESSION['id'] ?? 0);
if ($idUser === 0){
    header('Location: ../index.php');
    exit;
}
require_once dirname(__DIR__) . '/BaseDatos/gestorNotas.php';

$gestor = new GestorNotas();
$result = $gestor->modificarNota($nuevoTitulo,$nuevaDescripcion,$nuevoColor,$idNota,$idUser);
if($result){
    $_SESSION['toast'] = [
      'type'  => 'success',
      'title' => 'Exito!',
      'msg'   => 'Se modifico la nota correctamente'
    ];
} else {
    $_SESSION['toast'] = [
      'type'  => 'error',
      'title' => 'Error!!',
      'msg'   => 'No se pudo modificar la nota'
    ];
}

header('Location: paginaNotas.php');
exit;

?>