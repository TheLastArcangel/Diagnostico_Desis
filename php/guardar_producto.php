<?php

require_once "conexion.php";

$input = json_decode(file_get_contents("php://input"), true);

$codigo = $input['codigo'];
$nombre = $input['nombre'];
$id_bodega = $input['id_bodega'];
$id_sucursal = $input['id_sucursal'];
$moneda = $input['moneda'];
$precio = $input['precio'];
$plastico = (int)$input['plastico'];
$metal = (int)$input['metal'];
$madera = (int)$input['madera'];
$vidrio = (int)$input['vidrio'];
$textil = (int)$input['textil'];
$descripcion = $input['descripcion'];

try {
    $stmt = $conn->prepare("INSERT INTO productos (codigo, nombre, id_bodega, id_sucursal, id_moneda, precio, plastico, metal, madera, vidrio, textil, descripcion) VALUES (:codigo, :nombre, :id_bodega, :id_sucursal, :moneda, :precio, :plastico, :metal, :madera, :vidrio, :textil, :descripcion)");
    $stmt->execute([
        ':codigo' => $codigo,
        ':nombre' => $nombre,
        ':id_bodega' => $id_bodega,
        ':id_sucursal' => $id_sucursal,
        ':moneda' => $moneda,
        ':precio' => $precio,
        ':plastico' => $plastico,
        ':metal' => $metal,
        ':madera' => $madera,
        ':vidrio' => $vidrio,
        ':textil' => $textil,
        ':descripcion' => $descripcion
    ]);

    echo json_encode(['éxito' => true, 'mensaje' => 'Producto guardado exitosamente.']);
} catch (PDOException $e) {
    echo json_encode(['error' => false, 'mensaje' => $e->getMessage()]);
}

?>