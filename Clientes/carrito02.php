<?php
    // carrito02.php
    session_start();
    if (!isset($_SESSION['nombreUsuario'])) {
        header("Location: login.php");
        exit();
    } else {
        $nombreUsuario = $_SESSION['nombreUsuario'];
    }

    require 'funciones/conecta.php';
    $conn = conecta();

    // Verificar si hay un pedido activo
    if (!isset($_SESSION['idPedido'])) {
        header('Location: productos.php');
        exit();
    }

    $idPedido = $_SESSION['idPedido'];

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

    // Procesar finalización del pedido
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fecha = date('Y-m-d');
        
        // Actualizar el estado del pedido
        $sqlFinalizar = "UPDATE pedidos SET status = 1, fecha = ? WHERE id = ?";
        $stmtFinalizar = $conn->prepare($sqlFinalizar);
        $stmtFinalizar->bind_param("si", $fecha, $idPedido);

        if ($stmtFinalizar->execute()) {
            // Aquí comenzamos a restar el stock de cada producto
            $sqlActualizarStock = "UPDATE productos p
                                JOIN pedidos_productos pp ON p.id = pp.id_producto
                                SET p.stock = p.stock - pp.cantidad
                                WHERE pp.id_pedido = ?";
            $stmtActualizarStock = $conn->prepare($sqlActualizarStock);
            $stmtActualizarStock->bind_param("i", $idPedido);
            $stmtActualizarStock->execute();

            // Verifica si se actualizó el stock correctamente
            if ($stmtActualizarStock->affected_rows > 0) {
                $success = true; // Bandera para mostrar la notificación
            } else {
                $success = false;
            }
        } else {
            $mensaje = "Hubo un error al finalizar el pedido.";
            $success = false;
        }

        unset($_SESSION['idPedido']);
    }


?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Confirmar Pedido</title>
        <style>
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

            h1 {
                font-size: 3rem;
                margin-bottom: 1rem;
                font-weight: bold;
                color: #6a0dad;
            }


            /* Tabla de productos-Carrito ------------------------------------------------------------------------------------------------------------------------- */

            .table {
                display: grid;
                grid-template-columns: 2fr 1fr 1fr 1fr;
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

            /*confirmacion ---------------------------------------------------------------------------------------------------------------------------------------------*/
            .modal-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                display: none;
                justify-content: center;
                align-items: center;
                z-index: 1000;
            }

            .modal {
                background: #fff;
                padding: 20px;
                border-radius: 10px;
                width: 90%;
                max-width: 400px;
                text-align: center;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);

                
            }

            .modal h2 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }

            .modal button {
                padding: 10px 20px;
                margin: 10px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 1rem;
                font-weight: bold;
            }

            .btn-confirmar {
                background-color: #6a0dad;
                color: white;
            }

            .btn-cancelar {
                background-color: #6a0dad;
                color: white;
            }

            .btn-confirmar:hover {
                background-color: #4b0082;
            }

            .btn-cancelar:hover {
                background-color: #4b0082;
            }

            .notificacion {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background-color: #b370e3;
                color: white;
                padding: 20px;
                border-radius: 10px;
                text-align: center;
                font-size: 1.2rem;
                z-index: 1000;
                display: none; /* Oculto por defecto */
            }

            /* Estilo para el botón de siguiente paso ---------------------------------------------------------------------------------------------------------------------------------------------*/
            .siguiente-paso {
                width: 250px;  /* El botón no ocupa todo el ancho */
                padding: 12px 16px;  /* Menos espacio de relleno para hacerlo más pequeño */
                font-size: 20px;  /* Tamaño de fuente más pequeño */
                margin-top: 20px;
                margin-right: 515px;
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

        </style>

        <script>
            function mostrarModal() {
                // Mostrar el modal
                const overlay = document.getElementById('modal-overlay');
                overlay.style.display = 'flex';
            }

            function ocultarModal() {
                // Ocultar el modal
                const overlay = document.getElementById('modal-overlay');
                overlay.style.display = 'none';
            }

            function confirmarFinalizacion() {
                mostrarModal();
                return false; // Previene el envío del formulario hasta que se confirme
            }

            function confirmarAccion() {
                // Envía el formulario tras confirmar
                document.getElementById('form-finalizar').submit();
            }

            function mostrarNotificacion() {
                const notificacion = document.getElementById('notificacion');
                notificacion.style.display = 'block';

                // Ocultar la notificación después de 5 segundos y redirigir
                setTimeout(() => {
                    notificacion.style.display = 'none';
                    window.location.href = 'index.php';
                }, 5000);
            }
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

        <section class="productos-destacados">
            <h1>Finalizar Pedido</h1>
            <?php if (isset($mensaje)): ?>
                <div class="mensaje <?php echo strpos($mensaje, 'éxito') !== false ? 'mensaje-exito' : 'mensaje-error'; ?>">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <div class="table">
                <div class="header">Producto</div>
                <div class="header">Cantidad</div>
                <div class="header">Costo unitario</div>
                <div class="header">Subtotal</div>  
            
                <?php foreach ($productos as $producto): ?>
                    <div class="cell"><?php echo htmlspecialchars($producto['nombre']); ?></div>
                    <div class="cell"><?php echo $producto['cantidad']; ?></div>
                    <div class="cell">$<?php echo number_format($producto['costo'], 2); ?></div>
                    <div class="cell">$<?php echo number_format($producto['subtotal'], 2); ?></div>
                <?php endforeach; ?>

                <div class="total-row">
                    Total: <span id="total">$<?php echo number_format($total, 2); ?></span>
                </div>
            </div>

            <div class="siguiente-paso-contenedor">
                <form id="form-finalizar" method="POST" onsubmit="return confirmarFinalizacion();">
                    <button class="siguiente-paso">Finalizar Pedido</button>
                </form>
                
                <div class="siguiente-paso-contenedor">
                    <form action="carrito01.php" method="GET">
                        <button class="siguiente-paso">Regresar</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Modal -->
        <div id="modal-overlay" class="modal-overlay">
            <div class="modal">
                <h2>¿Esta seguro de finalizar el pedido?</h2>
                <button class="btn-confirmar" onclick="confirmarAccion()">Confirmar</button>
                <button class="btn-cancelar" onclick="ocultarModal()">Cancelar</button>
            </div>
        </div>

        <!-- Notificación de éxito -->
        <?php if (isset($success) && $success): ?>
            <div id="notificacion" class="notificacion">
                ¡La compra fue realizada! Agradecemos su preferencia.
            </div>
            <script>mostrarNotificacion();</script>
        <?php endif; ?>

        <footer>
            <p>&copy; 2024 Lush. Todos los derechos reservados.</p>
            <p><a href="terminos.php">Términos y condiciones</a> | <a href="politica.php">Política de privacidad</a></p>
            <p><a href="#">Facebook</a> | <a href="#">Twitter</a> | <a href="#">Instagram</a></p>
        </footer>
    </body>
</html>
