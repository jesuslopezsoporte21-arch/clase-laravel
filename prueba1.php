<?php
include 'includes/header.php';

Class Empresa
{
    public $nombre;
    public $apellido;

    function __construct($nombre, $apellido)
    {
        $this -> nombre= $nombre;
        $this -> apellido = $apellido;

    }
}
$empresa1= new Empresa('Jesus', 'Lopez');

echo "<pre>";
var_dump($empresa1);
echo "</pre>";