<?php
    //productos_alta.php
    session_start();
    if(!$_SESSION['nombreUser']){
		header("Location: index.php");
	}else{
		$nombreUser = $_SESSION['nombreUser'];
	}
    
    require '../funciones/conecta.php';
    $con = conecta();
?>

<?php
function verificar_codigo_existente($codigo) {
    $con = conecta();
    $stmt = $con->prepare("SELECT codigo FROM productos WHERE codigo = ?");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    $stmt->store_result();
    $num_rows = $stmt->num_rows;
    $stmt->close();
    $con->close();
    return $num_rows > 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['codigo'])) {
        $codigo = $_POST['codigo'];
        if (verificar_codigo_existente($codigo)) {
            echo 'existe'; 
        } else {
            echo 'no_existe'; 
        }
    } else {
        echo "No se recibió el codigo a verificar.";
    }
    exit; 
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Alta de productos</title>
        <script src="../jquery-3.3.1.min.js" ></script>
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
            .error-message {
                color: #dc3545; /* Color del mensaje de error */
                font-size: 14px;
                display: none; /* Inicialmente oculto */
            }

            .success-message {
                color: #28a745; /* Color del mensaje de éxito */
                font-size: 14px;
                display: none; /* Inicialmente oculto */
            }
            #corrobora{
                color: #3789ff;
                font-size: 15px;
            }

        </style>

        <script>
                $(document).ready(function() {
                    $("#codigo").on('blur', function() {
                        var codigo = $(this).val();
                        if (codigo) {
                            $.ajax({
                                url: 'productos_alta.php', 
                                type: 'POST',
                                data: { codigo: codigo },
                                success: function(response) {
                                    if (response.trim() == 'existe') {
                                        $('#codigoError').text('El codigo ' + codigo + ' ya existe.').show().delay(5000).fadeOut();
                                        $('#codigo').val(''); 
                                    } else {
                                        $('#codigoError').hide(); 
                                    }
                                },
                                error: function(xhr, status, error) {
                                    console.error('Error en la solicitud AJAX:', status, error);
                                }
                            });
                        }
                    });
                    
                    $('#forma01').on('submit', function(e) {
                        e.preventDefault(); 
                        var fieldsFilled = true;
                        $('.error-message').hide(); 
                        
                        // Verifica si todos los campos están llenos
                        $('#forma01 input[type="text"]').each(function() {
                            if ($(this).val() === "") {
                                fieldsFilled = false;
                            }
                        });
                        
                        if (!fieldsFilled) {
                            $('#formError').text("Faltan campos por llenar.").show().delay(5000).fadeOut();
                        } else {
                            this.submit(); 
                        }
                    });
                });
            </script>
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
            
            <!-- Formulario -------------------------------------------------------------------------------->
            <form name="forma01" method="post" action="productos_salva.php" enctype="multipart/form-data">
                <input type="text" id="nombre" name="nombre" placeholder="Nombre" value="<?php echo isset($_POST['nombre']) ? $_POST['nombre'] : ''; ?>" required><br>
                <input type="text" id="descripcion" name="descripcion" placeholder="descripcion" value="<?php echo isset($_POST['descripcion']) ? $_POST['descripcion'] : ''; ?>" required><br>
                <input type="text" name="codigo" id="codigo" placeholder="Codigo" required /><br>
                <div id="codigoError" class="error-message"></div>
                
                <input type="number" id="costo" name="costo" placeholder="precio" value="<?php echo isset($_POST['costo']) ? $_POST['costo'] : ''; ?>" required><br>
                <input type="number" id="stock" name="stock" placeholder="stock" value="<?php echo isset($_POST['stock']) ? $_POST['stock'] : ''; ?>" required><br>
                <label>Imagen del producto:</label>
                <input type="file" name="foto" required><br>

                <input type="submit" value="Registrar">
                <a href="productos_lista.php">Regresar</a>
            </form>
        </div>
    </body>
</html>
