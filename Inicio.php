<?php
session_start();
if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

include "conection.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['borrar_id'])) {
    $borrarId = $_POST['borrar_id'];
    $sqlDelete = "DELETE FROM aprendices WHERE id = ?";
    $stmtDelete = $conexion->prepare($sqlDelete);
    $stmtDelete->execute([$borrarId]);
}

$sql = "SELECT id, nombre, documento, programa, promedio, foto FROM aprendices";
$stmt = $conexion->query($sql);
$aprendices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .container {
        max-width: 800px;
        margin: 50px auto;
        padding: 20px;
    }

    h2 {
        text-align: center;
    }

    .login {
        border: black solid 1px;
        text-decoration: none;
        padding: 10px 15px;
        background-color: #F2340F;
        color: black;
    }

    .login2 {
        background-color: #007bff;
        color: black;
        margin-right: 10px;
        border: black solid 1px;
        text-decoration: none;
        padding: 10px 15px;
    }

    .Update {
        color: black;
        background-color: #eeff00ff;
        border: black solid 1px;
        text-decoration: none;
        padding: 5px 10px;
    }

    button {
        color: black;
        border: black solid 1px;
        padding: 5px 10px;
        background-color: #00ff40ff;
    }
</style>

<h2>Bienvenido, <?= htmlspecialchars($_SESSION['nombre_usuario']) ?>!</h2>
<div class="container">
    <h3>Lista de aprendices</h3>
    <table border="1" cellpadding="8" style="border-collapse:collapse; margin-top:20px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Programa</th>
                <th>Promedio</th>
                <th>Foto</th>
                <th>Ajustes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($aprendices as $aprendiz): ?>
                <tr>
                    <td><?= htmlspecialchars($aprendiz['id']) ?></td>
                    <td><?= htmlspecialchars($aprendiz['nombre']) ?></td>
                    <td><?= htmlspecialchars($aprendiz['documento']) ?></td>
                    <td><?= htmlspecialchars($aprendiz['programa']) ?></td>
                    <td><?= htmlspecialchars($aprendiz['promedio']) ?></td>
                    <td>
                        <?php
                        $rutaFoto = !empty($aprendiz['foto']) ? $aprendiz['foto'] : 'Media/foto.jpg';
                        ?>
                        <img src="<?= htmlspecialchars($rutaFoto) ?>" alt="Foto" style="width:60px;height:60px;border-radius:50%;object-fit:cover;">
                    </td>
                    <th>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="borrar_id" value="<?= htmlspecialchars($aprendiz['id']) ?>">
                            <button type="submit" onclick="return confirm('¿Seguro que deseas borrar este registro?');">Borrar</button>
                        </form>
                        <a class="Update" href="update.php?id=<?= htmlspecialchars($aprendiz['id']) ?>">Actualizar</a>
                    </th>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<br>
<a href="creader.php" class="login2">Agregar aprendiz</a>
<a href="logout.php" class="login">Cerrar sesión</a>