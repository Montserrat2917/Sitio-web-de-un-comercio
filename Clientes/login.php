<?php
    // login.php
    session_start();
    if (isset($_SESSION['nombreUsuario'])) {
        header("Location: index.php");
    }
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Inicio de Sesión</title>
        
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                margin: 0;
                padding: 0;
                background-color: #f4f1fa;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                flex-direction: column;
            }
            h2 {
                margin-bottom: 20px;  
            }
            form {
                max-width: 360px;
                width: 100%;
                padding: 30px;
                background-color: #fff;
                border-radius: 10px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                text-align: center;
            }

            input[type="text"],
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
                background-color: #b370e3;
                color: white;
                border: none;
                border-radius: 8px;
                padding: 12px;
                cursor: pointer;
                font-weight: 600;
                transition: background-color 0.3s;
            }
            input[type="submit"]:hover {
                background-color: #4b0082;
            }

            .siguiente-paso {
                width: 200px;  /* El botón no ocupa todo el ancho */
                padding: 12px 16px;  /* Menos espacio de relleno para hacerlo más pequeño */
                font-size: 16px;  /* Tamaño de fuente más pequeño */
                margin-top: 20px;
                background-color: #b370e3;
                color: white;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                font-weight: 200;
                transition: background-color 0.3s;
                display: inline-block;
                
            }

            .siguiente-paso:hover {
                background-color: #4b0082;
            }

        </style>
        <script src="jquery-3.3.1.min.js"></script>
        <script>
            function envia() {
                var correo = document.forma01.correo.value;
                var pass = document.forma01.pass.value;
                if (correo === "" || pass === "") {
                    $('#mensaje').html('<br><span style="color:red;">Por favor, llena todos los campos.</span>');
                    setTimeout(function() { 
                        $('#mensaje').html('');
                        }, 5000);
                    return;
                } else {
                    $.ajax({
                        url: 'funciones/valida_clientes.php',
                        type: 'post',
                        dataType: 'text',
                        data: { correo: correo, pass: pass },
                        success: function(res) {
                            if (res == "1") {
                                window.location.href = 'index.php';
                            } else {
                                $('#mensaje').html('<br><span style="color:red;">Datos incorrectos</span>');
                                setTimeout(function() {
                                    $('#mensaje').html('');
                                }, 5000);
                            }
                        },
                        error: function() {
                            alert('<br><span style="color:red;">El usuario no fue encontrado </span>');
                        }
                    });
                }
            }
        </script>
    </head>
    <body>
        <h2>Iniciar Sesión</h2>
        <br>
        <form name="forma01" method="POST" onsubmit="envia(); return false;">
            <input type="text" name="correo" id="correo" placeholder="Correo electrónico" value="@" /><br><br>
            <input type="password" name="pass" id="pass" placeholder="Escribe tu contraseña" /><br><br>
            <input type="submit" id="enviar" value="Enviar" />
            <button class="siguiente-paso" onclick="window.location.href='index.php'; return false;">Regresar</button>
        </form>
        <div id="mensaje"></div>
    </body>
</html>
