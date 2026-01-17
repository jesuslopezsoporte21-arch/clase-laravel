<?php 
include 'includes/header.php';

Class Empleados
{
    public $nombre;
    public $apellido;
    public $departamento;
    public $email;
    public $codigo;
}

$empleado= new Empleados;

$empleado -> nombre = "Fernando";
$empleado -> apellido = "Carbajal";
$empleado -> email = "ferna@gmail.com";
$empleado -> codigo = "0001";

echo "<pre>";
var_dump($empleado);
echo "</pre>";

?>
