<?php
require_once(__DIR__ . "/../Config/conexion.php");

session_start();

if (!isset($_SESSION['id_user']) || empty($_SESSION['id_user'])) {
    echo 'error';
    exit();
}

$id_user = intval($_SESSION['id_user']);

if (!$conn) {
    echo 'error';
    exit();
}

$id_paquete = isset($_POST['id_paquete']) ? intval($_POST['id_paquete']) : 0;
$cantidad_personas = isset($_POST['cantidad_personas']) ? intval($_POST['cantidad_personas']) : 0;

if ($id_paquete > 0 && $cantidad_personas > 0) {
    mysqli_begin_transaction($conn);

    try {
        // Lock the package row to verify and decrement capacity atomically
        $stmt_check = mysqli_prepare($conn, "SELECT cantidad_personas_max FROM paquetes WHERE id_paquete = ? FOR UPDATE");
        if (!$stmt_check) {
            throw new Exception('Error al preparar verificación de paquete');
        }

        mysqli_stmt_bind_param($stmt_check, "i", $id_paquete);
        mysqli_stmt_execute($stmt_check);
        $result_check = mysqli_stmt_get_result($stmt_check);

        if (!$result_check || mysqli_num_rows($result_check) === 0) {
            mysqli_stmt_close($stmt_check);
            throw new Exception('Paquete no encontrado');
        }

        $row_check = mysqli_fetch_assoc($result_check);
        $disponibles = intval($row_check['cantidad_personas_max']);
        mysqli_stmt_close($stmt_check);

        if ($disponibles < $cantidad_personas) {
            throw new Exception('No hay suficientes espacios disponibles');
        }

        // Insert reservation with prepared statement
        $stmt_reserva = mysqli_prepare($conn, "INSERT INTO reservas (id_user, id_paquete, cantidad_personas) VALUES (?, ?, ?)");
        if (!$stmt_reserva) {
            throw new Exception('Error al preparar registro de reserva');
        }

        mysqli_stmt_bind_param($stmt_reserva, "iii", $id_user, $id_paquete, $cantidad_personas);
        if (!mysqli_stmt_execute($stmt_reserva)) {
            mysqli_stmt_close($stmt_reserva);
            throw new Exception('Error al registrar reserva');
        }
        mysqli_stmt_close($stmt_reserva);

        // Update package capacity with prepared statement
        $stmt_update = mysqli_prepare($conn, "UPDATE paquetes SET cantidad_personas_max = cantidad_personas_max - ? WHERE id_paquete = ?");
        if (!$stmt_update) {
            throw new Exception('Error al preparar actualización de cupos');
        }

        mysqli_stmt_bind_param($stmt_update, "ii", $cantidad_personas, $id_paquete);
        if (!mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);
            throw new Exception('Error al actualizar cupos');
        }
        mysqli_stmt_close($stmt_update);

        mysqli_commit($conn);
        echo 'success';
    } catch (Exception $e) {
        mysqli_rollback($conn);
        error_log("Reservation transaction error: " . $e->getMessage());
        echo 'error';
    }
} else {
    echo 'error';
}

mysqli_close($conn);
?>
