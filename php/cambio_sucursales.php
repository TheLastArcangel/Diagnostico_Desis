<?php

require_once "obtener_sucursales.php";
require_once "conexion.php";

header('Content-Type: application/json');

$datos_sucursales = procesar_cambios_sucursales($conn, $_POST['id_bodega']);

echo json_encode($datos_sucursales);

exit;
?>