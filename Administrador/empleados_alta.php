<?php
    //empleados_alta.php
    session_start();
    if(!$_SESSION['nombreUser']){
		header("Location: index.php");
	}else{
		$nombreUser = $_SESSION['nombreUser'];
	}
    
    require 'funciones/conecta.php';
    $con = conecta();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Alta de Empleados</title>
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
        <!-- parte del formulario ----------------------------------------------------------------- -->
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                margin: 0;
                padding: 0;
                background-color: #e0e7ff;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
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
                border-color: #6366forma01;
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
            a {
                display: block;
                margin: 16px auto 0;
                width: 50%;
                padding: 8px;
                background-color: #4f46e5;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                text-align: center; 
                transition: background-color 0.3s;
                font-weight: 600;
            }

            a:hover {
                background-color: #3730a3;
            }
            #mensaje{
                color: #F00;
                font-size: 18px;
            }
            #corrobora{
                color: #3789ff;
                font-size: 15px;
            }

        </style>

        <script>
            var fall = 0; // Variable global para controlar si el correo está registrado

            function valida() {
                var correo = document.forma01.correo.value;

                if (!correo) {
                    fall = 0;
                    return;
                }

                $.ajax({
                    url: 'verificar_correo.php',
                    type: 'post',
                    data: { correo: correo },
                    dataType: 'text',
                    success: function(res) {
                        if (res === "existe") {
                            $('#corrobora').html('Este correo ya esta en uso');
                            setTimeout(() => { $('#corrobora').html(''); }, 5000);
                            fall = 1;
                        } else {
                            fall = 0;
                        }
                    },
                    error: function() {
                        alert('Error, archivo no encontrado...');
                    }
                });
            }



            function envia() {
                valida(); // Asegúrate de que `fall` se actualice primero

                setTimeout(function() { // Dar tiempo a la respuesta AJAX
                    var nombre = document.forma01.nombre.value;
                    var apellidos = document.forma01.apellidos.value;
                    var correo = document.forma01.correo.value;
                    var pass = document.forma01.pass.value;
                    var rol = document.forma01.rol.value;

                    if (!nombre || !apellidos || !correo || !pass || rol == 0 || fall == 1) {
                        $('#mensaje').html('Faltan campos por llenar o correo ya registrado');
                        setTimeout(() => { $('#mensaje').html(''); }, 5000);
                    } else {
                        document.forma01.method = 'post';
                        document.forma01.action = 'empleados_salva.php';
                        document.forma01.submit();
                    }
                }, 300); // Tiempo estimado para la respuesta del servidor
            }


        </script>
    </head>

    <body>
        <div class="container">
            <!-- Menu -------------------------------------------------------------------------->
            <div class="menu">
                <button class="boton" onClick="location.href='bienvenido.php'">INICIO</button>
                <button class="boton" onClick="location.href='empleados_lista.php'">EMPLEADOS</button>
                <button class="boton" onClick="location.href='productos/productos_lista.php'">PRODUCTOS</button>
                <button class="boton" onClick="location.href='promociones/promociones_lista.php'">PROMOCIONES</button>
                <button class="boton" onClick="location.href='pedidos/pedidos_lista.php'">PEDIDOS</button>
                <button class="boton" onClick="location.href='salir.php'">SALIR</button>
            </div>
            
            <!-- Formulario -------------------------------------------------------------------------------->
            <form name="forma01" method="post" action="empleados_salva.php" enctype="multipart/form-data">
                <input type="text" id="nombre" name="nombre" placeholder="Nombre" value="<?php echo isset($_POST['nombre']) ? $_POST['nombre'] : ''; ?>" required><br>
                <input type="text" id="apellidos" name="apellidos" placeholder="Apellidos" value="<?php echo isset($_POST['apellidos']) ? $_POST['apellidos'] : ''; ?>" required><br>
                <input type="email" id="correo" name="correo" placeholder="Correo" value="<?php echo isset($_POST['correo']) ? $_POST['correo'] : ''; ?>" required><br>
                
                <?php if (isset($_GET['error']) && $_GET['error'] == 'correo_existente') { ?>
                    <div id="corrobora" style="color: red; font-size: 14px;">Este correo ya esta en uso</div>
                <?php } ?>
                
                <input type="password" id="pass" name="pass" placeholder="Contraseña" required><br>
                <select id="rol" name="rol" required>
                    <option value="1" <?php echo isset($_POST['rol']) && $_POST['rol'] == 1 ? 'selected' : ''; ?>>Gerente</option>
                    <option value="2" <?php echo isset($_POST['rol']) && $_POST['rol'] == 2 ? 'selected' : ''; ?>>Ejecutivo</option>
                </select><br>
                <label>Imagen del empleado:</label>
                <input type="file" name="foto" required><br>

                <input onclick="envia()" type="submit" value="Registrar">
                <a href="empleados_lista.php">Regresar</a>
            </form>

        </div>
    </body>
</html>
