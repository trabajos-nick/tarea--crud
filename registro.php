<?php
include "conection.php";

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$usuario = $_POST["nombre_usuario"] ?? "";
	$password = $_POST["password"] ?? "";
	if ($usuario && $password) {
		// Encriptar la contraseña
		$passwordHash = password_hash($password, PASSWORD_DEFAULT);
		try {
			$sql = "INSERT INTO usuarios (nombre_usuario, clave_hash) VALUES (?, ?)";
			$stmt = $conexion->prepare($sql);
			$stmt->execute([$usuario, $passwordHash]);
			$mensaje = "Registro exitoso. Ahora puedes iniciar sesión.";
		} catch (PDOException $e) {
			$mensaje = "Error al registrar: " . $e->getMessage();
		}
	} else {
		$mensaje = "Por favor completa todos los campos.";
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registro</title>
	<style>
		.container {
			max-width: 400px;
			margin: 50px auto;
			padding: 20px;
			border: 1px solid #ccc;
			border-radius: 5px;
			box-shadow: 0 0 10px rgba(0,0,0,0.1);
		}
		label {
			display: block;
			margin-bottom: 8px;
		}
		button {
			color: black;
			border: black solid 1px;
			padding: 10px 15px;
			background-color: #0FBDF2;
		}
		a {
			border: black solid 1px;
			text-decoration: none;
			padding: 10px 15px;
			background-color: #F2340F;
			color: black;
		}
		
	</style>
</head>
<body>
	<div class="container">
		<h2>Registrar nueva sesión</h2>
		<?php if ($mensaje): ?>
			<div class="<?php echo strpos($mensaje, 'exitoso') !== false ? 'mensaje' : 'error'; ?>">
				<?php echo $mensaje; ?>
			</div>
		<?php endif; ?>
		<form method="post">
			<label for="nombre_usuario">Usuario:</label>
			<input type="text" id="nombre_usuario" name="nombre_usuario" required>
				<br>
			<label for="password">Contraseña:</label>
			<input type="password" id="password" name="password" required>
			<br>
			<br>
			<button type="submit">Registrar</button>
		</form>
		<p>Ya tienes una cuenta?</p>
		<a href="login.php">Inicia sesión</a>
	</div>
</body>
</html>
