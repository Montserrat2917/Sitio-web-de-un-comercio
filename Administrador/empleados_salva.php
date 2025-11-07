<?php
//empleados_salva.php

require 'funciones/conecta.php';
$con = conecta();

// Cachar variables
$nombre = $_REQUEST['nombre'];
$apellidos = $_REQUEST['apellidos'];
$correo = $_REQUEST['correo'];
$pass = $_REQUEST['pass'];
$rol = $_REQUEST['rol'];
$archivo_n = $_FILES['foto']['name'];
$archivo = $_FILES['foto']['tmp_name'];

if ($archivo_n !== '') {
    $arreglo = explode(".", $archivo_n);
    $ext = end($arreglo);
    $dir = "archivos/";
    $archivo_enc = md5_file($archivo);
    $fileName = "$archivo_enc.$ext";
    copy($archivo, $dir . $fileName);
}

// Verificar si el correo ya existe
$sql = "SELECT id FROM empleados WHERE correo = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Enviar mensaje de error y mantener los datos
    header("Location: empleados_alta.php?error=correo_existente");
    exit;
}


// Encriptar contraseña
$passEnc = md5($pass);

// Insertar datos
$sql = "INSERT INTO empleados (nombre, apellidos, correo, pass, rol, eliminado, archivo_n, archivo) 
        VALUES (?, ?, ?, ?, ?, 0, ?, ?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("ssssiss", $nombre, $apellidos, $correo, $passEnc, $rol, $archivo_n, $fileName);
$stmt->execute();

header("Location: empleados_lista.php");
?>
