<?php
include "conection.php";

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST["nombre"] ?? "";
    $documento = $_POST["documento"] ?? "";
    $programa = $_POST["programa"] ?? "";
    $promedio = $_POST["promedio"] ?? "";
    if ($nombre && $documento && $programa && is_numeric($promedio)) {
        $sql = "INSERT INTO aprendices (nombre, documento, programa, promedio) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$nombre, $documento, $programa, $promedio]);
        $mensaje = "Aprendiz agregado correctamente.";
    } else {
        $mensaje = "Completa todos los campos correctamente.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar aprendiz</title>
</head>
<style>
    .container {
        max-width: 400px;
        margin: 50px auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
    }
    input {
        width: calc(100% - 110px);
        padding: 8px;
        margin-bottom: 10px;
    }
    label {
        display: inline-block;
        width: 100px;
        margin-bottom: 10px;
    }
    button {
        color: black;
        border: black solid 1px;
        padding: 10px 15px;
        background-color: #838585ff;
    }
    
</style>
<body>
    <h2>Agregar nuevo aprendiz</h2>
    <?php if ($mensaje): ?>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>
    <div class="container">
    <form method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required><br>
        <label for="documento">Documento:</label>
        <input type="text" id="documento" name="documento" required><br>
        <label for="programa">Programa:</label>
        <input type="text" id="programa" name="programa" required><br>
        <label for="promedio">Promedio:</label>
        <input type="number" step="0.01" id="promedio" name="promedio" required><br><br>
        <button type="submit">Agregar aprendiz</button>
    </form>
    <form action="Inicio.php" method="get">
        <button type="submit">Volver a Inicio</button>
    </form></div>
</body>
</html>
