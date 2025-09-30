<?php
include 'conection.php';

session_start();
if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$id = $_GET['id'] ?? null;
$mensaje = "";

if ($id) {
	$sql = "SELECT * FROM aprendices WHERE id = ?";
	$stmt = $conexion->prepare($sql);
	$stmt->execute([$id]);
	$aprendiz = $stmt->fetch(PDO::FETCH_ASSOC);

	if (!$aprendiz) {
		$mensaje = "Aprendiz no encontrado.";
	}
} else {
	$mensaje = "ID no proporcionado.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $id) {
	$nuevoNombre = $_POST['nombre'] ?? null;
	$nuevoDocumento = $_POST['documento'] ?? null;
	$nuevoPrograma = $_POST['programa'] ?? null;
	$nuevoPromedio = $_POST['promedio'] ?? null;
	$nuevoId = $_POST['nuevo_id'] ?? $id;

	if ($nuevoNombre && $nuevoDocumento && $nuevoPrograma && $nuevoPromedio !== null && is_numeric($nuevoPromedio)) {
		$rutaFotoActual = $aprendiz['foto'] ?? null;
		$nuevaRutaFoto = $rutaFotoActual;

		if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
			$tmpName = $_FILES['foto']['tmp_name'];
			$fileSize = $_FILES['foto']['size'];
			$fileInfo = pathinfo($_FILES['foto']['name']);
			$extension = strtolower($fileInfo['extension'] ?? '');
			$extPermitidas = ['jpg','jpeg','png'];

			if (in_array($extension, $extPermitidas) && $fileSize <= 5 * 1024 * 1024) {
				$nombreArchivo = 'Media/aprendiz_' . $id . '_' . time() . '.' . $extension;
				if (!is_dir('Media')) {
					mkdir('Media');
				}
				if (move_uploaded_file($tmpName, $nombreArchivo)) {
					$nuevaRutaFoto = $nombreArchivo;
				} else {
					$mensaje = "No se pudo guardar la foto subida.";
				}
			} else {
				$mensaje = "Formato o tamaño de imagen no válido (jpg/jpeg/png, <=5MB).";
			}
		}

		if ($mensaje === "") {
			$sqlUpdate = "UPDATE aprendices SET id = :nuevo_id, nombre = :nombre, documento = :documento, programa = :programa, promedio = :promedio, foto = :foto WHERE id = :id";
			$statement = $conexion->prepare($sqlUpdate);
			$statement->bindParam(':nuevo_id', $nuevoId);
			$statement->bindParam(':nombre', $nuevoNombre);
			$statement->bindParam(':documento', $nuevoDocumento);
			$statement->bindParam(':programa', $nuevoPrograma);
			$statement->bindParam(':promedio', $nuevoPromedio);
			$statement->bindParam(':foto', $nuevaRutaFoto);
			$statement->bindParam(':id', $id);
			$statement->execute();

			$mensaje = "Datos actualizados correctamente.";

			if ($nuevoId != $id) {
				header('Location: update.php?id=' . urlencode($nuevoId));
				exit;
			}

			$sql = "SELECT * FROM aprendices WHERE id = ?";
			$stmt = $conexion->prepare($sql);
			$stmt->execute([$id]);
			$aprendiz = $stmt->fetch(PDO::FETCH_ASSOC);
		}
	} else {
		$mensaje = "Completa todos los campos y un promedio válido.";
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Actualizar aprendiz</title>
</head>
<body>
	<h2>Actualizar datos del aprendiz</h2>
	<?php if ($mensaje): ?>
		<p><?= htmlspecialchars($mensaje) ?></p>
	<?php endif; ?>
	<?php if (!empty($aprendiz)): ?>
		<form method="post" enctype="multipart/form-data">
			<label for="nuevo_id">ID:</label>
			<input type="text" name="nuevo_id" id="nuevo_id" value="<?= htmlspecialchars($aprendiz['id']) ?>" required><br>

			<label for="nombre">Nombre:</label>
			<input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($aprendiz['nombre']) ?>" required><br>

			<label for="documento">Documento:</label>
			<input type="text" name="documento" id="documento" value="<?= htmlspecialchars($aprendiz['documento']) ?>" required><br>

			<label for="programa">Programa:</label>
			<input type="text" name="programa" id="programa" value="<?= htmlspecialchars($aprendiz['programa']) ?>" required><br>

			<label for="promedio">Promedio:</label>
			<input type="number" step="0.01" name="promedio" id="promedio" value="<?= htmlspecialchars($aprendiz['promedio']) ?>" required><br>

			<label>Foto actual:</label><br>
			<?php $rutaFotoVista = !empty($aprendiz['foto']) ? $aprendiz['foto'] : 'Media/foto.jpg'; ?>
			<img src="<?= htmlspecialchars($rutaFotoVista) ?>" alt="Foto" style="width:60px;height:60px;border-radius:50%;object-fit:cover;"><br>
			<label for="foto">Cambiar foto (jpg/jpeg/png, máx. 5MB):</label>
			<input type="file" name="foto" id="foto" accept="image/jpeg,image/png"><br><br>

			<button type="submit">Actualizar datos</button>
		</form>
	<?php endif; ?>
	<br>
	<form action="Inicio.php" method="get">
		<button type="submit">Volver a Inicio</button>
	</form>
</body>
</html>
