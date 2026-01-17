<?php
include 'includes/header.php';

class Empleado{
    public $nombre;
    public $apellido;
    public $codigo;
    public $departamento;

    public function __construct($nombre, $apellido, $codigo, $departamento)
    {
        echo "Dentro del constructor";
        $this -> nombre = $nombre;
        $this -> apellido= $apellido;
        $this -> codigo = $codigo;
        $this -> departamento = $departamento;
    }
}

$empleado1 = new Empleado('Fernando', 'Carbajal', 123, 'lima');

echo "<pre>";
var_dump($empleado1);
echo "</pre>";







