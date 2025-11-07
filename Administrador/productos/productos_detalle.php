<?php
    //productos_detalle.php
    session_start();
    if(!$_SESSION['nombreUser']){
        header("Location: index.php");
    }else{
        $nombreUser = $_SESSION['nombreUser'];
    }

    require '../funciones/conecta.php';
    $con = conecta();
    $id = $_REQUEST['id'];
    $sql = "SELECT * FROM productos WHERE id = $id AND eliminado = 0";
    $res = $con->query($sql);
    $productos = $res->fetch_array();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Detalle del productos</title>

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

        <!--parte del detalle------------------------------------------------------------  -->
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
            .detalle {
                margin-top: 20px; 
                max-width: 360px;
                width: 100%;
                padding: 30px;
                background-color: #fff;
                border-radius: 10px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            }
            h2 {
                color: #1e293b;
                margin-bottom: 20px;
            }
            p {
                font-size: 16px;
                color: #1e293b;
                margin: 8px 0;
            }
            img {
                border-radius: 8px;
                margin-top: 16px;
                width: 300px;
                height: auto;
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
            a:hover {
                background-color: #3730a3;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <!-- Menu -------------------------------------------------------------------------->
            <div class="menu">
                <button class="boton" onClick="location.href='../bienvenido.php'">INICIO</button>
                <button class="boton" onClick="location.href='../empleados_lista.php'">EMPLEADOS</button>
                <button class="boton" onClick="location.href='productos_lista.php'">PRODUCTOS</button>
                <button class="boton" onClick="location.href='../promociones/promociones_lista.php'">PROMOCIONES</button>
                <button class="boton" onClick="location.href='../pedidos/pedidos_lista.php'">PEDIDOS</button>
                <button class="boton" onClick="location.href='../salir.php'">SALIR</button>
            </div>

            <!-- Detalles del usuario -------------------------------------------------------------------------->
             <div class="detalle">
                <h2>Detalle del productos</h2>
                <p><strong>Nombre:</strong> <?php echo $productos['nombre']?></p>
                <p><strong>Codigo:</strong> <?php echo $productos['codigo']; ?></p>
                <p><strong>Descripcion:</strong> <?php echo $productos['descripcion']; ?></p>
                <p><strong>costo:</strong> <?php echo $productos['costo']; ?></p>
                <p><strong>Stock:</strong> <?php echo $productos['stock']; ?></p>                
                <img src="../archivos/<?php echo $productos['archivo_n']; ?>" alt="Foto del producto"><br>
                <a href="productos_lista.php">Regresar</a>  
            </div
        </div>
    </body>
</html>
