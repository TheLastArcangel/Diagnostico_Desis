// Validar Código de Producto

    //Alert inputs
function validarCodigoProducto(codigo) {
    codigo = codigo.trim();

    if (codigo === "") {
        alert("El código del producto no puede estar en blanco.");
    return false;
    }

    const regex = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]+$/;
    if (!regex.test(codigo)) {
        alert("El código del producto debe contener letras y números");
    return false;
    }

    if (codigo.length < 5 || codigo.length > 15) {
        alert("El código del producto debe tener entre 5 y 15 caracteres.");
    return false;
    }

    return true;
}

    //Alert unicidad
async function verificarCodigoUnico(codigo) {
    try {
        const response = await fetch("php/verificar_codigo_unico.php?codigo=" + encodeURIComponent(codigo));
        const data = await response.json();
        if (data.existe) {
        alert("El código del producto ya está registrado.");
        return false;
    }
    return true;
    } catch (error) {
        console.error("Error al verificar código:", error);
    return false;
    }
}

//Validar Nombre Producto
function validarNombreProducto(nombre) {
    nombre = nombre.trim();

    if (nombre === "") {
        alert("El nombre del producto no puede estar en blanco.");
        return false;
    }

    if (nombre.length < 2 || nombre.length > 50) {
        alert("El nombre del producto debe tener entre 2 y 50 caracteres.");
        return false;
    }

    return true;
}

//Validar Precio Producto
function validarPrecioProducto(precio) {
    precio = precio.trim();

    if (precio === "") {
        alert("El precio del producto no puede estar en blanco.");
        return false;
    }

    const regex = /^\d+(\.\d{1,2})?$/;
    if (!regex.test(precio)) {
        alert("El precio del producto debe ser un número positivo con hasta dos decimales.");
        return false;
    }

    return true;
}

//Validar Material Producto
function validarMaterialProducto() {
    
    const checkboxes = document.querySelectorAll('input[name="materiales[]"]');

    //console.log(checkboxes);
    let count = 0;

    checkboxes.forEach((checkbox) => {
        if (checkbox.checked) {
            count++;
        }
    });

    if (count < 2) {
        alert("Debe seleccionar al menos dos materiales para el producto.");
        return false;
    }

    return true;
}

//Validar Bodega
function validarBodegaSeleccionada(idBodegad) {  
    if (!idBodegad) {
        alert("Debe seleccionar una bodega.");
        return false;
    }

    return true;
}

//Sucursales

    //Cargar cambios de sucursales de la bodega
function cargarSucursales(idBodega) {

    const sucursalSelect = document.getElementById("sucursal");
    sucursalSelect.innerHTML = '<option value=""></option>';

    const formData = new FormData();
    formData.append("id_bodega", idBodega);
    fetch("php/cambio_sucursales.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        sucursalSelect.innerHTML = '';

        if (data.sucursales && data.sucursales.length > 0) {

            sucursalSelect.innerHTML += '<option value=""></option>';
            data.sucursales.forEach(sucursal => {
                const option = document.createElement("option");
                option.value = sucursal.id;
                option.textContent = sucursal.nombre;
                sucursalSelect.appendChild(option);
            });
        }    
    })
    .catch(error => {
        console.error("Error:", error);
    });
}

    //Validar sucursal
function validarSucursalSeleccionada(idSucursal) {
    if (!idSucursal) {
        alert("Debe seleccionar una sucursal para la bodega seleccionada.");
        return false;
    }

    return true;
}

//Validar Monedas
function validarMonedaSeleccionada(moneda) {
    if (!moneda) {
        alert("Debe seleccionar una moneda para el producto.");
        return false;
    }

    return true;
}

//Validar Descripcion
function validarDescripcionProducto(descripcion) {
    descripcion = descripcion.trim();

    if (descripcion === "") {
        alert("La descripción del producto no puede estar en blanco.");
        return false;
    }

    if (descripcion.length < 10 || descripcion.length > 1000) {
        alert("La descripción del producto debe tener entre 10 y 1000 caracteres.");
        return false;
    }

    return true;
}

//Guardar Producto
async function guardarProducto(event) {
    event.preventDefault();

    //Valores de inputs
    const codigo = document.getElementById("codigo").value;
    const nombre = document.getElementById("nombre").value;
    const precio = document.getElementById("precio").value;
    const bodegaId = document.getElementById("bodega").value;
    const sucursalId = document.getElementById("sucursal").value;
    const moneda = document.getElementById("moneda").value;
    const descripcion = document.getElementById("descripcion").value;

    const plastico = document.getElementById("material_plastico").checked;
    const metal = document.getElementById("material_metal").checked;
    const madera = document.getElementById("material_madera").checked;
    const vidrio = document.getElementById("material_vidrio").checked;
    const textil = document.getElementById("material_textil").checked;

    console.log("Valores obtenidos:", {plastico, metal, madera, vidrio, textil});
    //Validaciones
    if (!validarCodigoProducto(codigo)) return;
    if (!await verificarCodigoUnico(codigo)) return;
    if (!validarNombreProducto(nombre)) return;
    if (!validarPrecioProducto(precio)) return;
    if (!validarMaterialProducto()) return;
    if (!validarBodegaSeleccionada(bodegaId)) return;
    if (!validarSucursalSeleccionada(sucursalId)) return;
    if (!validarMonedaSeleccionada(moneda)) return;
    if (!validarDescripcionProducto(descripcion)) return;

    
    //Guardar Producto
    const datos = {
        codigo: codigo,
        nombre: nombre,
        id_bodega: bodegaId,
        id_sucursal: sucursalId,
        moneda: moneda,
        precio: precio,
        plastico: plastico,
        metal: metal,
        madera: madera,
        vidrio: vidrio,
        textil: textil,
        descripcion: descripcion   
    }
    
    console.log("Datos a enviar:", datos);
    try {
        const response = await fetch("php/guardar_producto.php", { 
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(datos)
        });

        console.log("Respuesta raw:", response);
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }

        const producto = await response.json(); 

        if (producto.error) {
            console.error("Error al guardar en el servidor:", producto.mensaje);
            alert("Error al guardar el producto: " + producto.mensaje);
        } else {
            console.log("Respuesta Exitosa:", producto.mensaje);
            alert(producto.mensaje);
            document.getElementById('formulario_producto').reset();
        }

    } catch (error) {
        console.error("Fallo la solicitud fetch:", error);
        alert("No se pudo conectar con el servidor para guardar el producto.");
    }
}