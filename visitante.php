<?php
include("conexion.php");

$nombre = trim($_POST['nombre']);
$correo = trim($_POST['correo']);
$comentario = trim($_POST['comentario']);

$stmt = $conexion->prepare("INSERT INTO basedecuatro (nombre, correo, comentario) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $correo, $comentario);

$mensaje = "";
$tipo = "";

if ($stmt->execute()) {

    $mensaje = "Comentario enviado correctamente";
    $tipo = "success";
    $redirect = "index.html";

} else {

    $mensaje = "Error al enviar comentario";
    $tipo = "error";
    $redirect = "visitante.html";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Procesando...</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background-color: #0d0d0d;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    color: white;
}

.box {
    background-color: #f5c518;
    padding: 40px;
    border-radius: 10px;
    text-align: center;
    width: 350px;
    box-shadow: 0 0 20px rgba(0,0,0,0.6);
    color: black;
}

.success {
    color: #006400;
    font-weight: 600;
}

.error {
    color: #8b0000;
    font-weight: 600;
}

.loader {
    margin-top: 20px;
    border: 4px solid #fff;
    border-top: 4px solid black;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    animation: spin 1s linear infinite;
    margin-left: auto;
    margin-right: auto;
}

@keyframes spin {
    100% { transform: rotate(360deg); }
}
</style>

<meta http-equiv="refresh" content="2;url=<?php echo $redirect; ?>">

</head>
<body>

<div class="box">

    <h2 class="<?php echo $tipo; ?>">
        <?php echo $mensaje; ?>
    </h2>

    <p>Redirigiendo...</p>

    <div class="loader"></div>

</div>

</body>
</html>