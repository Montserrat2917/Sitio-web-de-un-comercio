<?php
//productos_salva.php

require '../funciones/conecta.php';
$con = conecta();

// Cachar variables
$nombre = $_REQUEST['nombre'];
$descripcion = $_REQUEST['descripcion'];
$codigo = $_REQUEST['codigo'];
$costo = $_REQUEST['costo'];
$stock = $_REQUEST['stock'];
$archivo_n = $_FILES['foto']['name'];
$archivo = $_FILES['foto']['tmp_name'];

if ($archivo_n !== '') {
    $arreglo = explode(".", $archivo_n);
    $ext = end($arreglo);
    $dir = "../archivos/";
    $archivo_enc = md5_file($archivo);
    $fileName = "$archivo_enc.$ext";
    copy($archivo, $dir . $fileName);
}

// Verificar si el codigo ya existe
$sql = "SELECT id FROM productos WHERE codigo = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $codigo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Enviar mensaje de error y mantener los datos
    header("Location: productos_alta.php?error=codigo_existente");
    exit;
}



// Insertar datos
$sql = "INSERT INTO productos (nombre,  codigo, descripcion, costo, stock, eliminado, archivo_n, archivo) 
        VALUES (?, ?, ?, ?, ?, 0, ?, ?)";
$stmt = $con->prepare($sql);
$stmt->bind_param("ssssiss", $nombre, $codigo, $descripcion, $costo, $stock, $archivo_n, $fileName);
$stmt->execute();

header("Location: productos_lista.php");
?>
