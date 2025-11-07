<?php
    session_start();
    if (!isset($_SESSION['nombreUser'])) {
        header("Location: ../index.php");
        exit();
    }

    require '../funciones/conecta.php';
    $conn = conecta();

    $idPedido = $_GET['id'];

    // Obtener productos del pedido
    $sql = "SELECT  
                pp.id AS idPedidoProducto, 
                p.nombre, 
                p.costo, 
                pp.cantidad, 
                (p.costo * pp.cantidad) AS subtotal 
            FROM pedidos_productos pp
            INNER JOIN productos p ON pp.id_producto = p.id
            WHERE pp.id_pedido = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idPedido);
    $stmt->execute();
    $result = $stmt->get_result();
    $productos = $result->fetch_all(MYSQLI_ASSOC);

    // Calcular el total
    $total = array_sum(array_column($productos, 'subtotal'));
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Detalle del Pedido</title>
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
            a {
                display: inline-block;
                margin-top: 16px;
                padding: 10px 20px;
                background-color: #4f46e5;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                transition: background-color 0.3s;
            }
        </style>
    </head>
    <body>
        <!-- Menu -------------------------------------------------------------------------->
        <div class="menu">
            <button class="boton" onClick="location.href='../bienvenido.php'">INICIO</button>
            <button class="boton" onClick="location.href='../empleados_lista.php'">EMPLEADOS</button>
            <button class="boton" onClick="location.href='../productos/productos_lista.php'">PRODUCTOS</button>
            <button class="boton" onClick="location.href='../promociones/promociones_lista.php'">PROMOCIONES</button>
            <button class="boton" onClick="location.href='pedidos_lista.php'">PEDIDOS</button>
            <button class="boton" onClick="location.href='../salir.php'">SALIR</button>
        </div>

        <h1>Detalle del Pedido</h1>
        <table>
            <thead>
                <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Costo unitario</th>
                <th>Subtotal</th>
                </tr>
            </thead>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                    <td><?php echo $producto['cantidad']; ?></td>
                    <td>$<?php echo number_format($producto['costo'], 2); ?></td>
                    <td>$<?php echo number_format($producto['subtotal'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" style="text-align: right;">Total:</td>
                <td>$<?php echo number_format($total, 2); ?></td>
            </tr>
        </table>
        <br>
        <a href="pedidos_lista.php">Regresar</a>
    </body>
</html>
