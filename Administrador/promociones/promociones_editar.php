<?php
    //productos_editar.php
    session_start();
    if(!$_SESSION['nombreUser']){
		header("Location: index.php");
	}else{
		$nombreUser = $_SESSION['nombreUser'];
	}

    require '../funciones/conecta.php';
    $con = conecta();

    $id = $_REQUEST['id'] ?? 0;
    $sql = "SELECT * FROM promociones WHERE id = $id AND eliminado = 0";
    $res = $con->query($sql);
    $promociones = $res->fetch_assoc();
    
    $error = $_SESSION['error'] ?? '';
    $datos = $_SESSION['datos'] ?? null;
    unset($_SESSION['error'], $_SESSION['datos']);     
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Editar promociones</title>
        <script src="js/jquery-3.3.1.min.js" ></script>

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

        <!--parte de editar------------------------------------------------------------  -->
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
            form {
                margin-top: 20px; 
                max-width: 600px;
                width: 100%;
                padding: 30px;
                background-color: #fff;
                border-radius: 10px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            }
            label {
                font-weight: 600;
                display: block;
                margin-bottom: 8px;
                color: #1e293b;
            }
            input[type="text"],
            input[type="number"],
            select {
                width: 100%;
                padding: 12px;
                margin: 8px 0 16px;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                box-sizing: border-box;
                transition: border-color 0.3s;
            }
            input[type="text"]:focus,
            input[type="number"]:focus,
            select:focus {
                border-color: #6366f1;
                outline: none;
            }
            input[type="file"] {
                margin: 8px 0 16px;
            }
            input[type="submit"] {
                width: 100%;
                background-color: #4f46e5;
                color: white;
                border: none;
                border-radius: 8px;
                padding: 12px;
                cursor: pointer;
                font-weight: 600;
                transition: background-color 0.3s;
            }
            input[type="submit"]:hover {
                background-color: #3730a3;
            }
            .foto-actual {
                text-align: center;
                margin-top: 10px;
            }
            .foto-actual img {
                border-radius: 8px;
                width: 600px;
                height: 200px;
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
        <script>
            function validaFormulario() {
                var nombre = document.getElementById('nombre').value;
                var archivo = document.querySelector('input[type="file"]').files[0];

                if (!nombre || !archivo) {
                    document.getElementById('mensaje').innerText = 'Faltan campos por llenar.';
                    setTimeout(() => { document.getElementById('mensaje').innerText = ''; }, 5000);
                    return false;
                }
            }
        </script>
    </head>
    <body>
        <!-- Menu -------------------------------------------------------------------------->
        <div class="menu">
            <button class="boton" onClick="location.href='../bienvenido.php'">INICIO</button>
            <button class="boton" onClick="location.href='../empleados_lista.php'">EMPLEADOS</button>
            <button class="boton" onClick="location.href='../productos/productos_lista.php'">PRODUCTOS</button>
            <button class="boton" onClick="location.href='promociones_lista.php'">PROMOCIONES</button>
            <button class="boton" onClick="location.href='../pedidos/pedidos_lista.php'">PEDIDOS</button>
            <button class="boton" onClick="location.href='../salir.php'">SALIR</button>
        </div>

        <form method="post" name="forma01" action="promociones_actualiza.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $promociones['id']; ?>">
            <input type="hidden" name="archivo_actual" value="<?php echo $promociones['archivo']; ?>">

            <input type="text" name="nombre" value="<?php echo $datos['nombre'] ?? $promociones['nombre']; ?>" required><br>
            <div class="foto-actual">
                <img src="../archivos/<?php echo $promociones['archivo']; ?>" alt="Foto de la promoción"><br>
            </div>
            <input type="file" id="archivo" name="archivo"><br>
            <input type="submit" value="Guardar">
            <a href="promociones_lista.php">Regresar</a>
        </form>
    </body>
</html>
