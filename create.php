<?php

include 'conection.php';

$sqlInsert = "INSERT INTO aprendices(nombre, documento, programa, promedio) 
              VALUES(:nombre, :documento, :programa, :promedio)";
$stmt = $conexion->prepare($sqlInsert);

$nombre = "Juan Pérez";
$documento = "123456789";
$programa = "ADSO";
$promedio = 4.3;

$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':documento', $documento);
$stmt->bindParam(':programa', $programa);
$stmt->bindParam(':promedio', $promedio);

$stmt->execute();

echo "Aprendiz insertado correctamente";
?>
