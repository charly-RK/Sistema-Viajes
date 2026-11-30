<?php
session_start();
require_once(__DIR__ . "/../Config/conexion.php");

$message = '';

if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];

    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : '';
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $direccion = isset($_POST['direccion']) ? trim($_POST['direccion']) : '';
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $cedula = isset($_POST['cedula']) ? trim($_POST['cedula']) : '';

    if (isset($_FILES['fotoU']) && $_FILES['fotoU']['error'] === UPLOAD_ERR_OK && !empty($_FILES['fotoU']['tmp_name'])) {
        $fotoUData = file_get_contents($_FILES['fotoU']['tmp_name']);
        $sql = "UPDATE usuarios SET nombre = ?, apellido = ?, correo = ?, direccion = ?, telefono = ?, cedula = ?, fotoU = ? WHERE usuario = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            $null = NULL;
            mysqli_stmt_bind_param($stmt, "ssssssbs", $nombre, $apellido, $correo, $direccion, $telefono, $cedula, $null, $usuario);
            mysqli_stmt_send_long_data($stmt, 6, $fotoUData);
            mysqli_stmt_execute($stmt);
            $message = "Perfil actualizado con éxito.";
            mysqli_stmt_close($stmt);
        }
    } else {
        $sql = "UPDATE usuarios SET nombre = ?, apellido = ?, correo = ?, direccion = ?, telefono = ?, cedula = ? WHERE usuario = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssss", $nombre, $apellido, $correo, $direccion, $telefono, $cedula, $usuario);
            mysqli_stmt_execute($stmt);
            $message = "Perfil actualizado con éxito.";
            mysqli_stmt_close($stmt);
        }
    }
} else {
    $message = "La sesión no ha sido iniciada.";
}

mysqli_close($conn);

$redirect = (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') 
    ? "../Vista/editar_perfil.php" 
    : "../Vista/edit_perfil_U.php";

header("Location: " . $redirect . "?message=" . urlencode($message));
exit;
