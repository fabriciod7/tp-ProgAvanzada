<?php
class Nota{
    private $contenido;
    private $titulo;
    private $color;
    private $fechayhora;
    public function __construct($descripcion, $titulo, $color, $date) {
        $this->contenido = $descripcion;
        $this->color = $color;
        $this->titulo = $titulo;
        $this->fechayhora = $date;
     }
    public function getDescripcion(){
        return $this->contenido;
    }
    public function getTitulo() {
        return $this->titulo;
    }
    public function getColor(){
        return $this->color;
    }
    public function getFechayHora(){
        return $this->fechayhora;
    }
}

?>