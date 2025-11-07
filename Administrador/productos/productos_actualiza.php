<?php
//productos_actualiza.php
require "../funciones/conecta.php";
$con = conecta();

$id = $_REQUEST['id'];
$nombre = $_REQUEST['nombre'];
$codigo = $_REQUEST['codigo'];
$descripcion = $_REQUEST['descripcion'];
$costo = $_REQUEST['costo'];
$stock = $_REQUEST['stock'];
$archivo_n = $_FILES['archivo']['name'];
$archivo = $_FILES['archivo']['tmp_name'];

// Comprobar si el codigo ya existe
$sql = "SELECT id FROM productos WHERE codigo = ? AND id != ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("si", $codigo, $id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Si el codigo ya existe, regresamos al formulario con un mensaje de error
    session_start();
    $_SESSION['error'] = 'El codigo ya está registrado. Por favor, elige otro.';
    $_SESSION['datos'] = $_REQUEST;
    header("Location: productos_editar.php?id=$id");
    exit;
}

$stmt->close();

// Procesar archivo si existe
if ($archivo_n !== '') {
    $arreglo = explode(".", $archivo_n);
    $ext = end($arreglo);
    $dir = "archivos/";
    $archivo_enc = md5_file($archivo);
    $fileName = "$archivo_enc.$ext";
    copy($archivo, $dir . $fileName);
} else {
    $fileName = $_REQUEST['archivo_actual']; 
    $archivo_n = $_REQUEST['archivo_nombre_actual'];
}

// Actualizar producto

$sql = "UPDATE productos 
        SET nombre='$nombre', descripcion='$descripcion', codigo='$codigo', stock=$stock, costo=$costo, archivo='$fileName', archivo_n='$archivo_n'
        WHERE id=$id";

if ($con->query($sql)) {
    header("Location: productos_lista.php");
} else {
    echo "Error al actualizar producto: " . $con->error;
}
?>
