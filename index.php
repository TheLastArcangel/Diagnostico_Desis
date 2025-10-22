<?php
function old($key) {
    return htmlspecialchars($_POST[$key] ?? '', ENT_QUOTES);
}

require_once __DIR__ . '/php/bodegas_controller.php';
require_once __DIR__ . '/php/conexion.php';
require_once __DIR__ . '/php/obtener_sucursales.php';
require_once __DIR__ . '/php/monedas_controller.php';

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registrar Producto</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="css/estilos.css">
    <script src="js/funciones.js" defer></script>
</head>

<body>

<div class="main container">
<form method="post" action="" id="formulario_producto" onsubmit="guardarProducto(event)">
    <h1>Formulario de Producto</h1>
    <div class="row">
        <div>
            <label for="codigo">Código</label>
            <input id="codigo" name="codigo" type="text" value="<?php echo old('codigo'); ?>">
        </div>
        <div>
            <label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" type="text" value="<?php echo old('nombre'); ?>" title="Ingresar el nombre completo del producto, asegurándose de que sea claro y descriptivo.">
        </div>
    </div>

    <div class="row">
        <div>
            <label for="bodega">Bodega</label>
            <select name="bodega" id="bodega" onchange="cargarSucursales(this.value)">
                <option value=""></option>
                <?php
                    imprimir_bodegas($conn);
                ?>
            </select>
        </div>
        <div>
            <label for="sucursal">Sucursal</label>
            <select name="sucursal" id="sucursal">
                <option value=""></option>
            </select>
        </div>
    </div>

    <div class="row">
        <div>
            <label for="moneda">Moneda</label>
            <select id="moneda" name="moneda">
                <option value=""></option>
                <?php
                    imprimir_monedas($conn);
                ?>
            </select>
        </div>
        <div>
            <label for="precio">Precio</label>
            <input id="precio" name="precio" type="number" step="0.01" value="<?php echo old('precio'); ?>">
        </div>
    </div>

    <div>
        <label for="materiales">Material de Producto</label>
        <div class="checkbox-group">
            <label><input type="checkbox" name="materiales[]" value="Plástico" id="material_plastico"> Plástico</label>
            <label><input type="checkbox" name="materiales[]" value="Metal" id="material_metal"> Metal</label>
            <label><input type="checkbox" name="materiales[]" value="Madera" id="material_madera"> Madera</label>
            <label><input type="checkbox" name="materiales[]" value="Vidrio" id="material_vidrio"> Vidrio</label>
            <label><input type="checkbox" name="materiales[]" value="Textil" id="material_textil"> Textil</label>
        </div>
    </div>
    
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="4"><?php echo old('descripcion'); ?></textarea>

    <div class="button-container">
    <button type="submit">Guardar Producto</button>
    </div>
</form>
</div>

</body>
</html>