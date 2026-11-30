<?php
session_start();
require_once(__DIR__ . "/../../Config/conexion.php");

if (!$conn) {
    die("Conexión fallida a la base de datos.");
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $correo  = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $rawPass = isset($_POST['contra']) ? $_POST['contra'] : '';

    if (empty($usuario) || empty($correo) || empty($rawPass)) {
        $message = "Por favor completa todos los campos requeridos.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $message = "El formato del correo electrónico no es válido.";
    } else {
        $contra = password_hash($rawPass, PASSWORD_BCRYPT);

        // Optional Hunter.io verification if API key is configured
        $apiKey = getenv('HUNTER_API_KEY');
        $emailValid = true;

        if (!empty($apiKey)) {
            $url = "https://api.hunter.io/v2/email-verifier?email=" . urlencode($correo) . "&api_key=" . urlencode($apiKey);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $response = curl_exec($ch);
            curl_close($ch);

            if ($response) {
                $result = json_decode($response, true);
                if (isset($result['data']['result']) && $result['data']['result'] === 'undeliverable') {
                    $emailValid = false;
                }
            }
        }

        if (!$emailValid) {
            $message = "El correo electrónico no es válido o no existe.";
        } else {
            // Check if username or email already exists
            $checkStmt = mysqli_prepare($conn, "SELECT id_user FROM usuarios WHERE usuario = ? OR correo = ?");
            if ($checkStmt) {
                mysqli_stmt_bind_param($checkStmt, "ss", $usuario, $correo);
                mysqli_stmt_execute($checkStmt);
                mysqli_stmt_store_result($checkStmt);

                if (mysqli_stmt_num_rows($checkStmt) > 0) {
                    $message = "El nombre de usuario o correo ya se encuentra registrado.";
                } else {
                    // Insert new user with prepared statement
                    $insertStmt = mysqli_prepare($conn, "INSERT INTO usuarios (usuario, correo, contra, rol, nombre, apellido, cedula, direccion) VALUES (?, ?, ?, 'usuario', '', '', '', '')");
                    if ($insertStmt) {
                        mysqli_stmt_bind_param($insertStmt, "sss", $usuario, $correo, $contra);
                        if (mysqli_stmt_execute($insertStmt)) {
                            $message = "Registro exitoso. Ahora puedes iniciar sesión.";
                        } else {
                            $message = "Error al registrar el usuario: " . mysqli_stmt_error($insertStmt);
                        }
                        mysqli_stmt_close($insertStmt);
                    } else {
                        $message = "Error del sistema al preparar la creación de cuenta.";
                    }
                }
                mysqli_stmt_close($checkStmt);
            } else {
                $message = "Error del sistema al validar datos existentes.";
            }
        }
    }
}

mysqli_close($conn);

header("Location: ./ingreso.php?message=" . urlencode($message));
exit();
?>
