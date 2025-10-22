<?php

// Configuración de la conexión a la base de datos PostgreSQL
$host = 'localhost';
$user = 'postgres';
$password = 'rellenar_contraseña'; 
$dbname = "formulario_producto_db";   
$port = "5433";             

try {
    // Crear la conexión
    $conn = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    // Configurar para mostrar errores en caso de fallos
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //printf("Conexión a PostgreSQL exitosa");
} catch (PDOException $e) {

    printf("Error de conexión: " . $e->getMessage());
}
?>