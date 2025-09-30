<?php
include 'conection.php';

$sqlRead = "SELECT * FROM vehiculos";
$statement = $conexion->query($sqlRead);
$vehiculos = $statement->fetchAll(PDO::FETCH_ASSOC);

foreach ($vehiculos as $vehiculo) {
    echo "id = {$vehiculo['id']}, marca = {$vehiculo['marca']}, modelo = {$vehiculo['modelo']}<br>";
}
?>
