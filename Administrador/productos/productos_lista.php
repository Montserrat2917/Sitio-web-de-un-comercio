<?php
    // productos_lista.php
    session_start();
    if(!$_SESSION['nombreUser']){
        header("Location: index.php");
    }else{
        $nombreUser = $_SESSION['nombreUser'];
    }

    require "../funciones/conecta.php";
    $con = conecta();

    $sql = "SELECT * FROM productos WHERE eliminado = 0";
    $res = $con->query($sql);
    $contador = $res->num_rows;
?>

<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Listado de productos</title>

        <script src="../jquery-3.3.1.min.js"></script>

        <!--parte del menu------------------------------------------------------------  -->
        <style>
            .container {
                display: flex;
                flex-direction: column;
                align-items: center;
                width: 80%;
                margin-top: 20px;
            }
            .menu {
                background-color: #fff;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                margin-bottom: 50px;
                width: 50%; 
                margin: 20px auto; 
            }
            
            .boton {
                background-color: #4f46e5;
                color: white;
                border: none;
                border-radius: 8px;
                padding: 12px 20px;
                cursor: pointer;
                font-weight: 600;
                margin: 2px;
                transition: background-color 0.3s;
            }
            .boton:hover {
                background-color: #3730a3;
            }
            h3 {
                color: #1e293b;
                margin-top: 20px;
                margin-bottom: 20px;
                
            }
        </style>
        <!--parte de la lista de los productos------------------------------------------------------------  -->
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                margin: 0;
                padding: 20;
                background-color: #e0e7ff;
                text-align: center;
            }

            .agregar {
                margin-bottom: 20px;
                text-align: right;
                padding: 10px 15px;
            }

            .agregar a {
                margin: 135px; 
                text-decoration: none;
                padding: 10px 15px;
                background-color: #4f46e5;
                color: white;
                border-radius: 8px;
            }

            .agregar a:hover {
                background-color: #3730a3;
            }
            
            table {
                margin: 20px auto; 
                width: 80%;
                padding: 30px;
                background-color: #fff;
                border-radius: 10px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                border-collapse: collapse;
            }

            th, td {
                padding: 12px 15px;
                text-align: left;
                border: 1px solid #ddd;
            }

            th {
                background-color: #4f46e5;
                color: white;
            }

            .actions-links a {
                margin-right: 10px;
                text-decoration: none;
                color: #007bff;
            }
        </style>
        
        <script>
            function eliminarProducto(id) {
                if (confirm("¿Estás seguro de que deseas eliminar este producto?")) {
                    $.ajax({
                        url: 'productos_elimina.php',
                        type: 'POST',
                        data: { id: id },
                        success: function(res) {
                            if (res == "success") {
                                $("#fila-" + id).hide();
                                alert("Producto eliminado exitosamente.");
                            } else {
                                alert("Error al eliminar producto.");
                            }
                        }
                    });
                }
            }
        </script>
    </head>
    <body>
        <!-- Menu -------------------------------------------------------------------------->
        <div class="menu">
            <button class="boton" onClick="location.href='../bienvenido.php'">INICIO</button>
            <button class="boton" onClick="location.href='../empleados_lista.php'">EMPLEADOS</button>
            <button class="boton" onClick="location.href='productos_lista.php'">PRODUCTOS</button>
            <button class="boton" onClick="location.href='../promociones/promociones_lista.php'">PROMOCIONES</button>
            <button class="boton" onClick="location.href='../pedidos/pedidos_lista.php'">PEDIDOS</button>
            <button class="boton" onClick="location.href='../salir.php'">SALIR</button>
        </div>

        <div>
            <h1>Listado de productos (<?php echo $contador; ?>) </h1>

            <div class="agregar">
                <a href="productos_alta.php">Crear nuevo registro</a>
            </div>

            <table>
                <thead>
                    <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Costo</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $res->fetch_array()):
                        $id = $row['id'];
                        $nombre = $row['nombre'];
                        $codigo = $row['codigo'];                        
                        $descripcion = $row['descripcion'];
                        $stock = $row['stock'];
                        $costo = $row['costo'];
                    ?>
                    <tr id="fila-<?php echo $id; ?>">
                        <td><?php echo $id; ?></td>
                        <td><?php echo $nombre; ?></td>
                        <td><?php echo $codigo; ?></td>
                        <td><?php echo $descripcion; ?></td>
                        <td><?php echo $costo; ?></td>                        
                        <td><?php echo $stock; ?></td>
                        <td class="actions-links">
                           <a href="productos_detalle.php?id=<?php echo $id; ?>">Detalles</a>
                            <a href="productos_editar.php?id=<?php echo $id; ?>">Editar</a>
                            <a href="javascript:void(0);" onclick="eliminarProducto(<?php echo $id; ?>);">Eliminar</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </body>
</html>
