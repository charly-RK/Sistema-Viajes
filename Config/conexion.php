<?php
// Paso 1. Conexion a una base de datos de php
$servername = "localhost";
$username = "root";
$password = '';
$databasename = "agencia";

// Create a connection to the database
$conn = mysqli_connect($servername, $username, $password, $databasename);

// Check if the connection was successful
/*if ($conn) {
  echo "Conectado";
} else {
  echo "Desconectado";
}*/

// Close the connection
//mysqli_close($conn);
?>
