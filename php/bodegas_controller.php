<?php
require_once "conexion.php";

function obtener_bodegas(PDO $pdo) {
    
    $bodegas = [];
    
    try {
        
        $stmt = $pdo->prepare("SELECT id, nombre FROM bodegas"); 
        $stmt->execute();
        $bodegas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Manejo de error específico para la consulta
        error_log("Error al obtener las bodegas: " . $e->getMessage());
        return []; // Devuelve un array vacío en caso de error
    }
    
    return $bodegas;
}

function imprimir_bodegas(PDO $pdo) {
    $bodegas = obtener_bodegas($pdo);
    
    foreach ($bodegas as $bodega) {
        echo '<option value="' . htmlspecialchars($bodega['id']) . '">';
        echo htmlspecialchars($bodega['nombre']);
        echo '</option>';
    }
}

?>