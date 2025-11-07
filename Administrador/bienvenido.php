<?php
    //bienvenido.php
    session_start();
    if (!isset($_SESSION['nombreUser'])) {
        header("Location: index.php");
        exit();
    } else {
        $nombreUser = $_SESSION['nombreUser'];
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Bienvenido</title>
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                margin: 0;
                padding: 0;
                background-color: #e0e7ff;
                display: flex;
                justify-content: flex-start; 
                align-items: center;
                height: 100vh;
                flex-direction: column;
                text-align: center;
            }
            .menu {
                background-color: #fff;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                margin-top: 20px; 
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
    </head>
    <body>
        <div class="menu">
            <button class="boton" onClick="location.href='bienvenido.php'">INICIO</button>
            <button class="boton" onClick="location.href='empleados_lista.php'">EMPLEADOS</button>
            <button class="boton" onClick="location.href='productos/productos_lista.php'">PRODUCTOS</button>
            <button class="boton" onClick="location.href='promociones/promociones_lista.php'">PROMOCIONES</button>
            <button class="boton" onClick="location.href='pedidos/pedidos_lista.php'">PEDIDOS</button>
            <button class="boton" onClick="location.href='salir.php'">SALIR</button>
        </div>
        <br>
        Hola <?php echo $nombreUser; ?>, bienvenido al sistema
    </body>
</html>
