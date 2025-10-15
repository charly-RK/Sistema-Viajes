<?php
include("../Config/conexion.php");

session_start();

if (!isset($_SESSION['id_user'])) {
    echo 'error';
    exit();
}

$id_user = $_SESSION['id_user'];

if (!$conn) {
    echo 'error';
    exit();
}

$id_paquete = isset($_POST['id_paquete']) ? intval($_POST['id_paquete']) : 0;
$cantidad_personas = isset($_POST['cantidad_personas']) ? intval($_POST['cantidad_personas']) : 0;

if ($id_paquete > 0 && $cantidad_personas > 0) {
    
    mysqli_begin_transaction($conn);
    
    try {
        
        $query_reserva = "INSERT INTO reservas (id_user, id_paquete, cantidad_personas) VALUES ($id_user, $id_paquete, $cantidad_personas)";
        if (!mysqli_query($conn, $query_reserva)) {
            throw new Exception('Error al insertar reserva');
        }
        
       
        $query_cantidad_actual = "SELECT cantidad_personas_max FROM paquetes WHERE id_paquete = $id_paquete";
        $result = mysqli_query($conn, $query_cantidad_actual);
        if (!$result) {
            throw new Exception('Error al obtener datos del paquete');
        }
        $row = mysqli_fetch_assoc($result);
        $cantidad_personas_max = $row['cantidad_personas_max'];
        
     
        if ($cantidad_personas_max - $cantidad_personas < 0) {
            throw new Exception('No hay suficientes espacios disponibles');
        }
        
       
        $nueva_cantidad_max = $cantidad_personas_max - $cantidad_personas;
        $query_actualizar_paquete = "UPDATE paquetes SET cantidad_personas_max = $nueva_cantidad_max WHERE id_paquete = $id_paquete";
        if (!mysqli_query($conn, $query_actualizar_paquete)) {
            throw new Exception('Error al actualizar datos del paquete');
        }
        
      
        mysqli_commit($conn);
        echo 'success';
        
    } catch (Exception $e) {
        
        mysqli_rollback($conn);
        echo 'error';
    }
} else {
    echo 'error';
}

mysqli_close($conn);
?>
