<?php
    //carrito01.php
    session_start();
    if (!isset($_SESSION['nombreUsuario'])) {
        header("Location: login.php");
        exit();
    } else {
        $nombreUsuario = $_SESSION['nombreUsuario'];
    }

    require 'funciones/conecta.php';

    $conn = conecta();


    // Obtener productos del carrito
    $idUsuario = $_SESSION['idUsuario'];
    $sqlPedido = "SELECT id FROM pedidos WHERE id_cliente = ? AND status = 0";
    $stmtPedido = $conn->prepare($sqlPedido);
    $stmtPedido->bind_param("i", $idUsuario);
    $stmtPedido->execute();
    $resultPedido = $stmtPedido->get_result();

    if ($resultPedido->num_rows > 0) {
        $pedido = $resultPedido->fetch_assoc();
        $idPedido = $pedido['id'];
        $_SESSION['idPedido'] = $idPedido;
    } else {
        $idPedido = null;
    }


    // Obtener productos del carrito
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

    // Calcular el total del carrito
    $total = array_sum(array_column($productos, 'subtotal'));
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Carrito</title>
        <style>
            /*detalles ---------------------------------------------------------------------------------------------------------------------------------------------*/
            body {
                margin: 0;
                font-family: 'Montserrat', sans-serif;
                background-color: #f4f1fa; /* Fondo lila claro */
                color: #2d2d2d; /* Texto gris oscuro */
                line-height: 1.6;
            }

            a {
                text-decoration: none;
                color: #6a0dad;
                transition: color 0.3s ease;
            }

            a:hover {
                color: #4b0082;
            }

            /* Tabla de productos-Carrito ------------------------------------------------------------------------------------------------------------------------- */

            .table {
                display: grid;
                grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
                gap: 1px;
                background-color: #ddd;
                border: 1px solid #d2b4de;
                max-width: 800px;
                margin: 0 auto;
                margin-top: 30px;
            }

            .header {
                background-color: #fff;
                font-weight: bold;
                text-align: center;
                padding: 10px;
                border: 1px solid #d2b4de;
            }

            .cell {
                background-color: #fff;
                text-align: center;
                padding: 10px;
                border: 1px solid #d2b4de;
            }

            .cell select {
                width: 60px;
                padding: 5px;
            }

            .cell a {
                color: #007BFF;
                text-decoration: none;
            }

            .cell a:hover {
                text-decoration: underline;
            }

            .total-row {
                font-weight: bold;
                background-color: #d2b4de;
                text-align: right;
                grid-column: span 4;
                padding: 10px;
                border: 1px solid #d2b4de;
            }

            .productos-destacados {
                padding: 4rem 2rem;

                text-align: center;
            }

            .productos-destacados h2 {
                font-size: 2.5rem;
                margin-bottom: 2rem;
                color: #6a0dad;
            }

            /* Header ---------------------------------------------------------------------------------------------------------------------------------------------*/
            header {
                background-color: #6a0dad;
                color: #fff;
                padding: 1rem 2rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
                position: sticky;
                top: 0;
                z-index: 1000;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            header .logo {
                font-size: 2.5rem;
                font-weight: bold;
                font-family: 'Georgia', serif;
            }

            header nav ul {
                list-style: none;
                display: flex;
                gap: 1rem;
                margin: 0;
                padding: 0;
            }

            header nav ul li {
                margin: 0;
            }

            header nav ul li a {
                padding: 0.5rem 1rem;
                font-size: 1rem;
                color: #fff;
                border-radius: 20px;
                background: rgba(255, 255, 255, 0.1);
                transition: background 0.3s ease;
            }

            header nav ul li a:hover {
                background: #ede7f6;
            }

            /*carrito ---------------------------------------------------------------------------------------------------------------------------------------------*/
            input[type="number"] {
                width: 100%;
                padding: 12px;
                margin: 8px 0 16px;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                box-sizing: border-box;
                transition: border-color 0.3s;
            }

            input[type="number"]:focus{
                border-color: #6366forma01;
                outline: none;
            }

            button {
                width: 100%;
                background-color: #b370e3;
                color: white;
                border: none;
                border-radius: 8px;
                padding: 12px;
                cursor: pointer;
                font-weight: 600;
                transition: background-color 0.3s;
            }

            button:hover {
                background-color: #4b0082;
            }

            /* Footer ---------------------------------------------------------------------------------------------------------------------------------------------*/
            footer {
                background-color: #333;
                color: #fff;
                text-align: center;
                padding: 2rem 1rem;
                margin-top: 2rem;
            }

            footer a {
                color: #6a0dad;
                margin: 0 0.5rem;
                font-size: 0.9rem;
            }

            footer a:hover {
                color: #ede7f6;
            }

            footer p {
                font-size: 0.9rem;
            }

            /*alertas ---------------------------------------------------------------------------------------------------------------------------------------------*/
            .mensaje {
                position: fixed;
                top: 0;
                left: 50%;
                transform: translateX(-50%);
                background-color: #4caf50;
                color: white;
                padding: 10px;
                border-radius: 5px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                z-index: 1000;
                width: auto;
                max-width: 80%;
                text-align: center;
                font-weight: bold;
                display: none;
            }

            .mensaje.error {
                background-color: #f8d7da;
                color: #721c24;
            }

            .mensaje.exito {
                background-color: #d4edda;
                color: #155724;
            }

            /* Estilos para el Modal de Confirmación */
            .modal {
                display: none; /* Inicialmente oculto */
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%); /* Centrado absoluto */
                width: 80%; /* Puedes ajustar el tamaño según sea necesario */
                max-width: 400px; /* Tamaño máximo para el modal */
                background: rgba(0, 0, 0, 0.5); /* Fondo semitransparente */
                z-index: 2000; /* Asegura que esté sobre el contenido */
                justify-content: center;
                align-items: center;
            }

            .modal-content {
                background-color: #fff;
                padding: 20px;
                border-radius: 8px;
                text-align: center;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            }

            .modal-btn {
                background-color: #6a0dad;
                color: white;
                padding: 10px 20px;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                margin: 10px;
                transition: background-color 0.3s ease;
            }

            .modal-btn:hover {
                background-color: #4b0082;
            }



            /* Estilo para el botón de siguiente paso ---------------------------------------------------------------------------------------------------------------------------------------------*/
            .siguiente-paso {
                width: 250px;  /* El botón no ocupa todo el ancho */
                padding: 12px 16px;  /* Menos espacio de relleno para hacerlo más pequeño */
                font-size: 20px;  /* Tamaño de fuente más pequeño */
                margin-top: 20px;
                margin-right: 500px;
                background-color: #b370e3;
                color: white;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 600;
                transition: background-color 0.3s;
                display: inline-block;
            }

            .siguiente-paso:hover {
                background-color: #4b0082;
            }

            .siguiente-paso-contenedor {
                text-align: right;  /* Alinea el botón a la derecha */
                margin-top: 20px;
            }

        </style>

        <script src="jquery-3.3.1.min.js" ></script>

        <script>
            $(document).ready(function () {
                // Mostrar mensaje
                function mostrarMensaje(mensaje, tipo) {
                    const mensajeElement = $('#mensaje');
                    mensajeElement.text(mensaje).removeClass('exito error').addClass(tipo).show();
                }

                $('#boton-siguiente').on('click', function (e) {
                    e.preventDefault(); // Evitar la acción predeterminada del botón

                    const productosEnCarrito = $('.table .cell').length; // Verificar la cantidad de filas en la tabla

                    if (productosEnCarrito <= 1) { // Solo está el encabezado, sin productos
                        mostrarMensaje('No hay productos para comprar en el carrito, por favor añada algo primero', 'error');
                        return;
                    }

                    // Si hay productos, continuar con la acción (redirección, por ejemplo)
                    window.location.href = 'carrito02.php';
                });

                // Actualizar la cantidad
                $('.cantidad').on('input', function() {
                    const idPedidoProducto = $(this).data('id');
                    const nuevaCantidad = parseInt($(this).val());

                    if (isNaN(nuevaCantidad) || nuevaCantidad <= 0) {
                        mostrarMensaje('La cantidad debe ser un número mayor que cero', 'error');
                        return;
                    }

                    $.ajax({
                        url: 'actualizarCarrito.php',
                        type: 'POST',
                        data: { idPedidoProducto: idPedidoProducto, cantidad: nuevaCantidad },
                        dataType: 'json',
                        success: function(data) {
                            if (data.success) {
                                // Actualizar el subtotal en la interfaz
                                $(`.subtotal[data-id="${idPedidoProducto}"]`).text(`$${data.subtotal}`);
                                // Actualizar el total del carrito
                                actualizarTotal();
                                mostrarMensaje('Cantidad actualizada con éxito', 'exito');
                            } else {
                                mostrarMensaje(data.message, 'error');
                            }
                        },
                        error: function() {
                            mostrarMensaje('Ocurrió un error al actualizar la cantidad', 'error');
                        }
                    });
                });

                // Mostrar el modal de confirmación
                $('.eliminar').on('click', function() {
                    const idPedidoProducto = $(this).data('id');
                    
                    // Mostrar el modal
                    $('#confirmModal').fadeIn();
                    
                    // Acción cuando se confirma la eliminación
                    $('#confirmYes').on('click', function() {
                        $.ajax({
                            url: 'eliminarDeCarrito.php',
                            type: 'POST',
                            data: { idPedidoProducto: idPedidoProducto },
                            dataType: 'json',
                            success: function(data) {
                                if (data.success) {
                                    // Eliminar la fila del producto
                                    $(`[data-id="${idPedidoProducto}"]`).closest('div.row').remove();
                                    // Actualizar el total del carrito
                                    actualizarTotal();
                                    mostrarMensaje('Producto eliminado con éxito', 'exito');

                                    setTimeout(() => {
                                        location.reload();
                                    }, 1000);
                                } else {
                                    mostrarMensaje(data.message, 'error');
                                }
                                // Ocultar el modal
                                $('#confirmModal').fadeOut();
                            },
                            error: function() {
                                mostrarMensaje('Ocurrió un error al eliminar el producto', 'error');
                                // Ocultar el modal
                                $('#confirmModal').fadeOut();
                            }
                        });
                    });

                    // Acción cuando se cancela la eliminación
                    $('#confirmNo').on('click', function() {
                        // Ocultar el modal
                        $('#confirmModal').fadeOut();
                    });
                });


                // Función para actualizar el total
                function actualizarTotal() {
                    let total = 0;
                    $('.subtotal').each(function () {
                        total += parseFloat($(this).text().replace('$', '').replace(',', ''));
                    });
                    $('#total').text(`$${total.toFixed(2)}`);
                }
            });
        </script>
    </head>
    <body>
        <header>
            <div class="logo">Lush</div>
            <nav>
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php">Productos</a></li>
                    <li><a href="contacto_formulario.php">Contacto</a></li>
                    <?php if (isset($_SESSION['nombreUsuario'])): ?>
                        <li><a href="logout.php">Salir</a></li>
                        <li><a href="carrito01.php">Ver carrito</a></li>
                        <li>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombreUsuario']); ?></li>
                    <?php else: ?>
                        <li><a href="login.php">Iniciar sesión</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </header>

        <div id="mensaje" class="mensaje"></div>

        <section class="productos-destacados">
            <h2>Carrito</h2>

            <div class="table">
                <div class="header">Producto</div>
                <div class="header">Cantidad</div>
                <div class="header">Costo unitario</div>
                <div class="header">Subtotal</div>
                <div class="header"></div>

                <?php foreach ($productos as $producto): ?>
                    <div class="cell"><?php echo htmlspecialchars($producto['nombre']); ?></div>
                    <div class="cell">
                        <input 
                            type="number" 
                            class="cantidad" 
                            data-id="<?php echo $producto['idPedidoProducto']; ?>" 
                            value="<?php echo $producto['cantidad']; ?>" min="1">
                    </div>
                    <div class="cell">$<?php echo number_format($producto['costo'], 2); ?></div>
                    <div class="cell subtotal" data-id="<?php echo $producto['idPedidoProducto']; ?>">
                        $<?php echo number_format($producto['subtotal'], 2); ?>
                    </div>
                    <div class="cell">
                        <button class="eliminar" data-id="<?php echo $producto['idPedidoProducto']; ?>">Eliminar</button>
                    </div>
                <?php endforeach; ?>

                <div class="total-row">
                    Total: <span id="total">$<?php echo number_format($total, 2); ?></span>
                </div>
            </div>

            <div class="siguiente-paso-contenedor">
                <button id="boton-siguiente" class="siguiente-paso">Continuar</button>
            </div>
        </section>


        <footer>
            <p>&copy; 2024 Lush. Todos los derechos reservados.</p>
            <p><a href="terminos.php">Términos y condiciones</a> | <a href="politica.php">Política de privacidad</a></p>
            <p><a href="#">Facebook</a> | <a href="#">Twitter</a> | <a href="#">Instagram</a></p>
        </footer>

        <div id="mensaje" class="mensaje" style="display:none;"></div>

        <div id="confirmModal" class="modal">
            <div class="modal-content">
                <h2>¿Estás seguro de que deseas eliminar este producto?</h2>
                <p>Esta acción no se puede deshacer.</p>
                <button id="confirmYes" class="modal-btn">Sí, eliminar</button>
                <button id="confirmNo" class="modal-btn">No, cancelar</button>
            </div>
        </div>
    </body>
</html>