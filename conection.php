<?php

$servidor="localhost";
$baseDatosNombre="sistema_sena";
$user="root";
$pass="";

try{

$conexion=new PDO("mysql:host=$servidor;dbname=$baseDatosNombre",$user,$pass);
$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo"Se conecto a la base de datos";

}catch(PDOException $e){

    die("Error de conexión a la base de datos");

}
?>

