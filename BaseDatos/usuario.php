<?php
class Usuario{
    private $nombre;
    private $contrasenia;
    
    public function __construct($name, $contra) {
        $this->contrasenia = $contra;
        $this->nombre= $name;
    }
    public function getNombre(){
        return $this->nombre;
    }
    public function getContrasenia(){
        return $this->contrasenia;
    }
    


}


?>