<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "agencia";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$message = ''; // Inicializar el mensaje

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $correo = $_POST['correo'];
    $contra = password_hash($_POST['contra'], PASSWORD_BCRYPT);

    // Escapar valores para prevenir inyecciones SQL
    $usuario = $conn->real_escape_string($usuario);
    $correo = $conn->real_escape_string($correo);
    $contra = $conn->real_escape_string($contra);

    // Verificar el correo electrónico utilizando la API de Hunter.io
    $api_key = 'ac7d05c79e6e3b043e872be5cf394bfa8fb2f14f'; // Reemplaza 'TU_CLAVE_API' con tu clave API de Hunter.io
    $url = "https://api.hunter.io/v2/email-verifier?email=" . urlencode($correo) . "&api_key=" . $api_key;

    // Realiza la solicitud usando cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);

    // Verifica si la respuesta tiene los campos esperados
    if (isset($result['data']['result']) && $result['data']['result'] == 'deliverable') {
        $sql = "INSERT INTO usuarios (usuario, correo, contra)
                VALUES ('$usuario', '$correo', '$contra')";

        if ($conn->query($sql) === TRUE) {
            $message = "Registro exitoso. Ahora puedes iniciar sesión.";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        $message = "El correo electrónico no es válido.";
    }
}

$conn->close();

// Redirige a la página de inicio de sesión o registro con el mensaje
header("Location: ./ingreso.php?message=" . urlencode($message));
exit;
?>