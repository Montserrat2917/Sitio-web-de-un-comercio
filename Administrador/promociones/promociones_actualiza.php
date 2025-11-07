<?php
//promociones_actualiza.php
require "../funciones/conecta.php";
$con = conecta();

$id = $_REQUEST['id'] ?? 0;
$nombre = $_REQUEST['nombre'];
$archivo_n = $_FILES['archivo']['name'];
$archivo = $_FILES['archivo']['tmp_name'];

// Procesar archivo si existe
if ($archivo_n !== '') {
    $arreglo = explode(".", $archivo_n);
    $ext = end($arreglo);
    $dir = "../archivos/";
    $archivo_enc = md5_file($archivo);
    $fileName = "$archivo_enc.$ext";
    copy($archivo, $dir . $fileName);
} else {
    $fileName = $_REQUEST['archivo_actual'];
}

// Actualizar promoción
$sql = "UPDATE promociones SET nombre = ?, archivo = ? WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param('ssi', $nombre, $fileName, $id);

if ($stmt->execute()) {
    header("Location: promociones_lista.php");
    exit;
} else {
    echo "Error al actualizar promoción: " . $con->error;
}
?>
