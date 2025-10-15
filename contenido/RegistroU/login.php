<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "agencia";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    $message = "Error de conexión: " . $conn->connect_error;
    header("Location: ./ingreso.php?message=" . urlencode($message));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contra = $_POST['contra'];

    // Escapar valores para prevenir inyecciones SQL
    $usuario = $conn->real_escape_string($usuario);

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($contra, $row['contra'])) {
            session_start();
            $_SESSION['usuario'] = $usuario;
            $_SESSION['rol'] = $row['rol'];

            if ($row['rol'] == 'admin') {
                header("Location: /Agencia/Vista/admin.php");
            } elseif ($row['rol'] == 'usuario') {
                header("Location: /Agencia/Vista/Inicio.php");
            } else {
                header("Location: ../index.php");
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
}

$conn->close();
?>
