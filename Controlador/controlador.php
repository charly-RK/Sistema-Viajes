<?php
$valorRecibido = isset($_GET['campo']) ? intval($_GET['campo']) : 0;

switch ($valorRecibido) {
    case 1:
        include("../Vista/admin.php");
        break;
    case 2:
        include("../Vista/ingresar_D.php");
        break;
    case 3:
        include("../Vista/ingresar_P.php");
        break;
    case 4:
        include("../Vista/buscar_admin.php");
        break;
    case 5:
        include("../Vista/mostrar_Destinos.php");
        break;
    case 6:
        include("../Vista/mostrar_Paquetes.php");
        break;
    case 7:
        include("../Vista/reportes.php");
        break;
    case 8:
        include("../Vista/perfilAD.php");
        break;
    case 9:
        include("../Vista/admin.php");
        break;
    case 10:
        $id_paquete = isset($_GET['id_paquete']) ? intval($_GET['id_paquete']) : null;
        include("../Vista/modificar_Paquete.php");
        break;
    case 11:
        $id_destino = isset($_GET['id_destino']) ? intval($_GET['id_destino']) : null;
        include("../Vista/modificar_Destino.php");
        break;
    case 12:
        include("../Vista/Inicio.php");
        break;
    case 13:
        include("../Vista/Nosotros.php");
        break;
    case 14:
        include("../Vista/Destinos.php");
        break;
    case 15:
        include("../Vista/Blogs.php");
        break;
    case 16:
        include("../Vista/Paquetes.php");
        break;
    case 17:
        include("../Vista/Reservaciones.php");
        break;
    case 18:
        include("../Vista/Perfil_U.php");
        break;
    case 19:
        include("../Vista/Inicio.php");
        break;
    default:
        include("../Vista/Inicio.php");
        break;
}
