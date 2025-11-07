<?php

session_start(); // Inicia la sesión para guardar el mensaje

$name = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$message = htmlspecialchars($_POST['message']);

if (!empty($name) && !empty($email) && !empty($message)) {
    $to = "sanchezlmontserrat@gmail.com";
    $subject = "Mensaje de contacto: $name";

    $body = '
    <html>
        <head>
            <title>Mensaje de Contacto</title>
        </head>
        <body>
            <h1>Email de: '.$name.'</h1>
            <p>'.$message.'</p>
        </body>
    </html>
    ';

    // Enviar el correo en formato HTML
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=utf-8\r\n";
    $headers .= "FROM: $name <$email>\r\n";
    $headers .= "Return-path: $to\r\n";

    // Enviar el correo
    if (mail($to, $subject, $body, $headers)) {
        $_SESSION['message'] = "Correo enviado con éxito.";
        $_SESSION['message_type'] = "success"; // Tipo de mensaje de éxito
    } else {
        $_SESSION['message'] = "Hubo un error al enviar el correo. Intenta de nuevo.";
        $_SESSION['message_type'] = "error"; // Tipo de mensaje de error
    }

    header("Location: contacto_formulario.php");
    exit();

} else {
    $_SESSION['message'] = "Por favor, llena todos los campos del formulario.";
    $_SESSION['message_type'] = "error"; // Tipo de mensaje de error
    header("Location: contacto_formulario.php");
    exit();
}
?>
