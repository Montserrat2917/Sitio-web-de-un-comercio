<?php
    session_start();
    require_once 'funciones/conecta.php';

    $conn = conecta();

    // Promoción al azar
    $promoQuery = "SELECT * FROM promociones WHERE eliminado = 0 ORDER BY RAND() LIMIT 1";
    $promoResult = mysqli_query($conn, $promoQuery);
    $promocion = mysqli_fetch_assoc($promoResult);

    // Productos al azar
    $productQuery = "SELECT * FROM productos WHERE eliminado = 0 ORDER BY RAND() LIMIT 6";
    $productResult = mysqli_query($conn, $productQuery);

    $conn->close();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Lush</title>
        <style>
            /* General Styles -----------------------------------------------------------------------------------------------------------------------------------------*/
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

            /* Header Styles */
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

            /* Hero Section ----------------------------------------------------------------------------------------------------------------------------------------- */
            .hero {
                background: linear-gradient(to bottom, #6a0dad, #ede7f6);
                color: #fff;
                text-align: center;
                padding: 5rem 2rem;
            }

            .hero h1 {
                font-size: 3rem;
                margin-bottom: 1rem;
                font-weight: bold;
            }

            .hero p {
                font-size: 1.2rem;
                margin-bottom: 2rem;
            }

            .hero img {
                width:600px;
                height: 200px;
                border-radius: 15px;
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            }

            /* Productos Destacados -----------------------------------------------------------------------------------------------------------------------------------------*/
            .productos-destacados {
                padding: 4rem 2rem;
                background-color: #fff;
                border-top: 5px solid #6a0dad;
                text-align: center;
            }

            .productos-destacados h2 {
                font-size: 2.5rem;
                margin-bottom: 2rem;
                color: #6a0dad;
            }

            .grid {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 2rem;
            }

            .producto {
                background-color: #f7f6fb;
                padding: 3rem;
                border-radius: 15px;
                width:300px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .producto:hover {
                transform: translateY(-10px);
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            }

            .producto img {
                max-width: 100%;
                border-radius: 10px;
                margin-bottom: 1rem;
            }

            .producto h3 {
                font-size: 1.5rem;
                color: #333;
            }

            .producto p {
                font-size: 1.1rem;
                color: #555;
                margin: 0.5rem 0;
            }

            .producto a {
                display: inline-block;
                padding: 0.2rem 3rem;
                color: #b370e3;
                border-radius: 10px;
                margin-top: 1rem;
                font-size: 1.2rem;
            }

            .producto a:hover {
                background-color: #4b0082;
            }

            /* Footer -----------------------------------------------------------------------------------------------------------------------------------------*/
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

            .mensaje-error {
                background-color: #f8d7da;
                color: #721c24;
            }

            .mensaje-exito {
                background-color: #d4edda;
                color: #155724;
            }
        </style>

        <script>
            function mostrarMensaje(mensaje, tipo) {
                var mensajeDiv = document.getElementById('mensaje');
                mensajeDiv.textContent = mensaje;
                
                // Limpiar clases de mensaje
                mensajeDiv.classList.remove('mensaje-error', 'mensaje-exito');
                
                // Agregar la clase correspondiente
                if (tipo === 'error') {
                    mensajeDiv.classList.add('mensaje-error');
                } else if (tipo === 'exito') {
                    mensajeDiv.classList.add('mensaje-exito');
                }

                // Mostrar el mensaje
                mensajeDiv.style.display = 'block';
                
                // Ocultar el mensaje después de 3 segundos
                setTimeout(function() {
                    mensajeDiv.style.display = 'none';
                }, 3000);
            }

            function agregarProducto(idProducto) {
                // Obtener la cantidad ingresada
                var cantidad = document.getElementById('cantidad_' + idProducto).value;

                // Validar que la cantidad sea un número mayor que 0
                if (isNaN(cantidad) || cantidad <= 0) {
                    mostrarMensaje('La cantidad debe ser un número mayor a 0.', 'error');
                    return;
                }

                // Enviar la solicitud AJAX
                fetch('agregarProducto.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json' // Se enviará como JSON
                    },
                    body: JSON.stringify({
                        idProducto: idProducto,
                        cantidad: cantidad
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarMensaje(data.message, 'exito'); // Mensaje de éxito
                    } else {
                        mostrarMensaje(data.message, 'error'); // Mensaje de error
                    }
                })
                .catch(error => {
                    console.error('Error al agregar al carrito:', error);
                    mostrarMensaje('Hubo un error al agregar el producto al carrito.', 'error');
                });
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

        <main>
            <section class="hero">
                <h1>Bienvenido a Lush</h1>
                <p>Descubre nuestras promociones y productos exclusivos.</p>
                <?php if ($promocion): ?>
                    <img src="../administrador/archivos/<?php echo $promocion['archivo']; ?>" alt="Promoción destacada">
                <?php else: ?>
                    <p>No hay promociones disponibles en este momento.</p>
                <?php endif; ?>
            </section>

            <section class="productos-destacados">
                <h2>Productos Destacados</h2>
                <div class="grid">
                    <?php
                    if ($productResult->num_rows > 0) {
                        while ($product = $productResult->fetch_assoc()) {
                            echo "<div class='producto'>";
                            echo "<a href='detalle.php?id=" . $product['id'] . "'><img src='../administrador/archivos/" . $product['archivo'] . "' alt='" . htmlspecialchars($product['nombre']) . "'></a>";
                            echo "<h3><a href='detalle.php?id=" . $product['id'] . "'>" . htmlspecialchars($product['nombre']) . "</a></h3>";
                            echo "<p>Código: " . htmlspecialchars($product['codigo']) . "</p>";
                            echo "<p>Costo: $" . number_format($product['costo'], 2) . "</p>";

                            if (isset($_SESSION['nombreUsuario'])) {
                                echo "<input type='number' id='cantidad_" . $product['id'] . "' name='cantidad' min='1' placeholder='Cantidad'>";
                                echo "<button onclick='agregarProducto(" . $product['id'] . ")'>Agregar al carrito</button>";
                            }
                            echo "</div>";
                        }
                    } else {
                        echo "<p>No hay productos disponibles.</p>";
                    }
                    ?>
                </div>
            </section>

        </main>

        <footer>
            <p>&copy; 2024 Lush. Todos los derechos reservados.</p>
            <p><a href="terminos.php">Términos y condiciones</a> | <a href="politica.php">Política de privacidad</a></p>
            <p><a href="#">Facebook</a> | <a href="#">Twitter</a> | <a href="#">Instagram</a></p>

        </footer>
        <div id="mensaje" class="mensaje" style="display:none;"></div>
    </body>
</html>
