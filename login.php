<?php
session_start();
include "conection.php";

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$usuario = $_POST["usuario"] ?? "";
	$password = $_POST["password"] ?? "";
	if ($usuario && $password) {
		$sql = "SELECT * FROM usuarios WHERE nombre_usuario = ?";
		$stmt = $conexion->prepare($sql);
		$stmt->execute([$usuario]);
		$user = $stmt->fetch(PDO::FETCH_ASSOC);
		if ($user && password_verify($password, $user["clave_hash"])) {
			$_SESSION["nombre_usuario"] = $usuario;
			header("Location: Inicio.php");
			exit;
		} else {
			$mensaje = "Usuario o contraseña incorrectos.";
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
	<title>Login</title>
	<style>
		.container {
			max-width: 400px;
			margin: 50px auto;
			padding: 20px;
			border: 1px solid #ccc;
			border-radius: 5px;
			box-shadow: 0 0 10px rgba(0,0,0,0.1);
		}
		button {
			color: black;
			border: black solid 1px;
			padding: 10px 15px;
			background-color: #0FBDF2;
		}
		.btn-link {
			color: black;
			border: black solid 1px;
			padding: 10px 15px;
			background-color: #F2340F;
		}
		.btn-link, a {
			text-decoration: none;
		}
	</style>
</head>
<body>
	<div class="container">
		<h2>Iniciar Sesión</h2>
		<form method="post">
			<label for="usuario">Usuario:</label>
			<input type="text" id="usuario" name="usuario" required style="width:100%;margin-bottom:10px;padding:8px;">
			<label for="password">Contraseña:</label>
			<input type="password" id="password" name="password" required style="width:100%;margin-bottom:20px;padding:8px;">
			<div class="btn-group">
				<button type="submit">Entrar</button>
				<p>No tienes una cuenta Registrate aqui</p>
				<br>
			<a href="registro.php" class="btn-link">Registro</a>
			</div>
		</form>
	</div>
</body>
</html>