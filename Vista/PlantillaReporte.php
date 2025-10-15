<?php
session_start(); // Inicia la sesión

include("../Config/conexion.php");

if (isset($_SESSION['usuario'])) { // Verifica si la variable $_SESSION['usuario'] está establecida
    $usuario = $_SESSION['usuario'];
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        // Obtener los datos del usuario
        $id_user = $usuario['id_user']; // Obtener el id_user
        $nombre = isset($usuario['nombre']) ? $usuario['nombre'] : '';
        $apellido = isset($usuario['apellido']) ? $usuario['apellido'] : '';
    }
}

$_SESSION['id_user'] = $id_user; // Guarda el id_user en la sesión
$_SESSION['nombre'] = $nombre; // Guarda el nombre de la sesión
$_SESSION['apellido'] = $apellido; // Guarda el apellido de la sesión
?>
<?php

require('../fpdf186/fpdf.php');
header('Content-Type: text/html; charset=utf-8');

class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        // Fondo de la cabecera
        $this->SetFillColor(0, 128, 128); // Teal
        $this->Rect(0, 0, 210, 30, 'F');

        // Logo o nombre de la empresa
        $this->Image('../Imagenes/logo2.png', 10, 10, 30);
        $this->SetFont('Arial', 'B', 18);
        $this->SetTextColor(255, 255, 255); // Texto blanco
        
        $this->Cell(0, 10, 'Ecuador Trails', 0, 1, 'C');
        
        // Subtítulo
        $this->SetFont('Arial', 'I', 14);
        $this->Cell(0, 10, utf8_decode('Explora Ecuador con nosotros'), 0, 1, 'C');
        
        // Línea de separación
        $this->SetDrawColor(255, 255, 255); // Línea blanca
        $this->Line(10, 30, 200, 30);
        
        // Nombre del responsable
        $this->SetFont('Arial', '', 12);
        $this->SetTextColor(255, 255, 255); // Texto blanco
        $nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : 'Nombre no encontrado';
        $apellido = isset($_SESSION['apellido']) ? $_SESSION['apellido'] : 'Apellido no encontrado';
        $this->Cell(0, 10, utf8_decode('Administrador responsable: ') . $nombre . ' ' . $apellido, 0, 1, 'C');
        
        // Línea de separación
        $this->Line(10, 40, 200, 40);
        
        // Fecha del reporte
        $this->SetFont('Arial', '', 11);
        $this->SetTextColor(0, 0, 0); // Texto negro
        $this->Cell(0, 10, 'Fecha del reporte: ' . date('d F Y'), 0, 1, 'C');
        
        // Espacio para el contenido
        $this->Ln(10);
    }

    // Pie de página
    function Footer()
    {
        // Posición a 1.5 cm del final
        $this->SetY(-30);

        // Fuente Arial itálica, tamaño 8
        $this->SetFont('Arial', 'I', 8);

        // Línea de separación
        $this->SetDrawColor(0, 128, 128); // Línea en color teal
        $this->Line(10, $this->GetY(), 200, $this->GetY());

        // Número de página y total de páginas
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' de {nb}', 0, 1, 'C');
        
        // Información de contacto
        $this->Cell(0, 5, utf8_decode('Dirección: Calle Principal #123, Riobamba'), 0, 1, 'C');
        $this->Cell(0, 5, utf8_decode('Teléfono: (123) 456-7890  Email: contacto@ecuadortrails.com'), 0, 1, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();



?>
