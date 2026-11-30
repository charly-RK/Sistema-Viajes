<?php
require_once(__DIR__ . "/../../Config/conexion.php");

if (!$conn) {
    $message = "Error de conexión a la base de datos.";
    header("Location: ./ingreso.php?message=" . urlencode($message));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $contra  = isset($_POST['contra']) ? $_POST['contra'] : '';

    if (empty($usuario) || empty($contra)) {
        $message = "Por favor completa todos los campos.";
        header("Location: ./ingreso.php?message=" . urlencode($message));
        exit();
    }

    $stmt = mysqli_prepare($conn, "SELECT id_user, usuario, contra, rol FROM usuarios WHERE usuario = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $usuario);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            if (password_verify($contra, $row['contra'])) {
                session_start();
                $_SESSION['id_user'] = $row['id_user'];
                $_SESSION['usuario'] = $row['usuario'];
                $_SESSION['rol']     = $row['rol'];

                if ($row['rol'] == 'admin') {
                    header("Location: ../../Vista/admin.php");
                } elseif ($row['rol'] == 'usuario') {
                    header("Location: ../../Vista/Inicio.php");
                } else {
                    header("Location: ../../index.php");
                }
                exit();
            } else {
                $message = "Contraseña incorrecta.";
                header("Location: ./ingreso.php?message=" . urlencode($message));
                exit();
            }
        } else {
            $message = "No existe una cuenta con ese nombre de usuario.";
            header("Location: ./ingreso.php?message=" . urlencode($message));
            exit();
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Error en el servidor al procesar la solicitud.";
        header("Location: ./ingreso.php?message=" . urlencode($message));
        exit();
    }
}

mysqli_close($conn);
?>
