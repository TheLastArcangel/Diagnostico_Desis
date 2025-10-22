<?php

require_once "conexion.php";

function obtener_sucursales(PDO $pdo, $id_bodega) {
    
    if (!filter_var($id_bodega, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)))) {
        return []; 
    }
    
    $sucursales = [];
    
    try {
        $stmt = $pdo->prepare("SELECT id, nombre FROM sucursales WHERE id_bodega = :id_bodega");
        $stmt->bindParam(':id_bodega', $id_bodega);
        $stmt->execute();
        $sucursales = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Manejo de error específico para la consulta
        error_log("Error al obtener las sucursales: " . $e->getMessage());
        return []; // Devuelve un array vacío en caso de error
    }
    
    return $sucursales;
}

function procesar_cambios_sucursales(PDO $pdo, $id_bodega) {
    
    $id_bodega = filter_input(INPUT_POST, 'id_bodega', FILTER_VALIDATE_INT);
    
    $response = ['sucursales' => []];

    if (isset($_POST['id_bodega']) && !empty($_POST['id_bodega'])) {
        $sucursales = obtener_sucursales($pdo, $id_bodega); 
        $response['sucursales'] = $sucursales;
    }
    
    return $response;
}
?>