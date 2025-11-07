<?php
    //contacto_formulario
    session_start();
    require_once 'funciones/conecta.php';

    $conn = conecta();

    if (isset($_GET['status'])) {
        if ($_GET['status'] == 'success') {
            echo "<p style='color: green;'>¡Mensaje enviado con éxito!</p>";
        } elseif ($_GET['status'] == 'error') {
            echo "<p style='color: red;'>Error al enviar el mensaje. Inténtalo de nuevo.</p>";
        } elseif ($_GET['status'] == 'empty') {
            echo "<p style='color: orange;'>Por favor, completa todos los campos.</p>";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contacto</title>
        <style>
            /* General Styles */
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

            /* Footer Styles */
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

            /* Centrar el título */
            h1 {
                text-align: center;
                font-size: 2rem;
                margin-bottom: 2rem;
                color: #333; /* Negro suave */
            }

            /* Estilos del formulario ---------------------------------------------------------------------------------------------*/
            form {
                background-color: #fff;
                padding: 2rem;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
                margin: 2rem auto;
                width: 80%;
                max-width: 600px;
                display: flex;
                flex-direction: column;
                align-items: center;
                box-sizing: border-box;
            }

            form label {
                display: block;
                font-size: 1rem;
                font-weight: bold;
                margin-bottom: 0.5rem;
                color: #333; 
                width: 100%; 
                text-align: left; 
            }

            form input, form textarea {
                width: 100%;
                max-width: 500px; 
                padding: 0.8rem;
                margin-bottom: 1.2rem;
                border-radius: 5px;
                border: 1px solid #ddd;
                font-size: 1rem;
                color: #333;
                background-color: #f9f4ef;
                transition: border-color 0.3s ease;
                box-sizing: border-box; 
            }

            form input:focus, form textarea:focus {
                border-color: #bf5fa4; 
                outline: none;
            }

            form button {
                background-color: #b370e3;
                color: #fff; 
                padding: 0.8rem 2rem;
                border-radius: 5px;
                font-size: 1rem;
                font-weight: bold;
                cursor: pointer;
                border: none;
                transition: background-color 0.3s ease, transform 0.2s ease;
                align-self: center; 
            }

            form button:hover {
                background-color: #3730a3;
                transform: translateY(-3px);
            }

            form button:active {
                transform: translateY(1px);
            }

            form textarea {
                resize: vertical; 
            }

            /* mensajes de éxito o error */
            .message {
                padding: 1rem;
                margin: 1rem 0;
                border-radius: 5px;
                text-align: center;
                font-weight: bold;
            }
            .success {
                background-color: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }
            .error {
                background-color: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }
        </style>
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

        <h1>¿Tienes algún problema con la pagina?</h1>
        <h1>Nosotros te ayudamos</h1>

        <form action="contacto_envia.php" method="POST">
        <label for="name">Nombre:</label> <br>
        <input type="text" name="name" id="name" placeholder="Ingresa tu nombre" require> <br>
        <label for="email">Correo:</label> <br>
        <input type="email" name="email" id="email" placeholder="Ingresa tu email" require> <br>
        <label for="message">Mensaje:</label> <br>
        <textarea name="message" id="message" rows="5" placeholder="Ingresa el mensaje" require ></textarea> <br>
        <button type="submit">Enviar</button>

            <?php
                // Mostrar mensaje de éxito o error si existe en la sesión
                if (isset($_SESSION['message'])) {
                    $message_type = $_SESSION['message_type']; // Success or error
                    echo "<div class='message $message_type'>{$_SESSION['message']}</div>";
                    // Limpiar el mensaje después de mostrarlo
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                }
            ?>
        </form>


        <footer>
                <p>&copy; 2024 Lush. Todos los derechos reservados.</p>
                <p><a href="terminos.php">Términos y condiciones</a> | <a href="politica.php">Política de privacidad</a></p>
                <p><a href="#">Facebook</a> | <a href="#">Twitter</a> | <a href="#">Instagram</a></p>

        </footer>
    </body>
</html>