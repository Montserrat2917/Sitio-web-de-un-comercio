<?php
    //empleados_editar.php
    session_start();
    if(!$_SESSION['nombreUser']){
		header("Location: index.php");
	}else{
		$nombreUser = $_SESSION['nombreUser'];
	}

    require "funciones/conecta.php";
    $con = conecta();

    $id = $_REQUEST['id'] ?? 0;
    $sql = "SELECT * FROM empleados WHERE id = $id AND eliminado = 0";
    $res = $con->query($sql);
    $empleado = $res->fetch_assoc();
    
    $error = $_SESSION['error'] ?? '';
    $datos = $_SESSION['datos'] ?? null;
    unset($_SESSION['error'], $_SESSION['datos']); 
    
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Editar Empleado</title>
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
                max-width: 360px;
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
            input[type="email"],
            input[type="password"],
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
            input[type="email"]:focus,
            input[type="password"]:focus,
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
                width: 150px;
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
        </style>
        <script>
            var fall = 0; 

            function valida() {
                var correo = document.forma01.correo.value;
                if (!correo) {
                    fall = 0;
                } else {
                    $.ajax({
                        url: 'verificar_correo.php',
                        type: 'post',
                        data: { 'correo': correo, 'id': document.forma01.id.value }, 
                        dataType: 'text',
                        success: function (res) {
                            if (res === "existe") {
                                $('#corrobora').html('Correo ya registrado :T');
                                setTimeout(function () {
                                    $('#corrobora').html('');
                                }, 5000);
                                fall = 1;
                            } else {
                                $('#corrobora').html('');
                                fall = 0;
                            }
                        },
                        error: function () {
                            alert('Error, archivo no encontrado...');
                        }
                    });
                }
            }

            function enviar() {
                var nombre = document.forma01.nombre.value;
                var apellidos = document.forma01.apellidos.value;
                var correo = document.forma01.correo.value;
                var pass = document.forma01.pass.value;
                var rol = document.forma01.rol.value;
            
                if (!nombre || !apellidos || !correo || !pass || rol == 0 || fall == 1) {
                    $('#mensaje').html('Faltan campos por llenar');
                    setTimeout(function () {
                        $('#mensaje').html('');
                    }, 5000);
                } else {
                    document.forma01.submit(); 
            }

        </script>
    </head>
    <body>
        <!-- Menu -------------------------------------------------------------------------->
        <div class="menu">
            <button class="boton" onClick="location.href='bienvenido.php'">INICIO</button>
            <button class="boton" onClick="location.href='empleados_lista.php'">EMPLEADOS</button>
            <button class="boton" onClick="location.href='productos/productos_lista.php'">PRODUCTOS</button>
            <button class="boton" onClick="location.href='promociones/promociones_lista.php'">PROMOCIONES</button>
            <button class="boton" onClick="location.href='pedidos/pedidos_lista.php'">PEDIDOS</button>
            <button class="boton" onClick="location.href='salir.php'">SALIR</button>
        </div>

        <form method="post" name="forma01" action="empleados_actualiza.php" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $empleado['id']; ?>">
            <input type="hidden" name="archivo_actual" value="<?php echo $empleado['archivo']; ?>">
            <input type="hidden" name="archivo_nombre_actual" value="<?php echo $empleado['archivo_n']; ?>">
            <input type="text" name="nombre" value="<?php echo $datos['nombre'] ?? $empleado['nombre']; ?>" required><br>
            <input type="text" name="apellidos" value="<?php echo $datos['apellidos'] ?? $empleado['apellidos']; ?>" required><br>
            <input type="email" name="correo" value="<?php echo $datos['correo'] ?? $empleado['correo']; ?>" required><br>
            <?php if ($error): ?>
                <div style="color: red;"><?php echo $error; ?></div>
            <?php endif; ?>
            <input type="password" name="pass" placeholder="Contraseña"><br>
            <select name="rol" required>
                <option value="1" <?php if (($datos['rol'] ?? $empleado['rol']) == 1) echo 'selected'; ?>>Gerente</option>
                <option value="2" <?php if (($datos['rol'] ?? $empleado['rol']) == 2) echo 'selected'; ?>>Ejecutivo</option>
            </select><br>
            <div class="foto-actual">
                <img src="archivos/<?php echo $empleado['archivo_n']; ?>" alt="Foto del empleado"><br>
            </div>
            <input type="file" id="archivo" name="archivo"><br>
            <input type="submit" value="Guardar">
            <a href="empleados_lista.php">Regresar</a>
        </form>
    </body>
</html>
