<?php
//promociones_salva.php
require '../funciones/conecta.php';
$con = conecta();

$nombre = $_POST['nombre'];
$archivo_n = $_FILES['foto']['name'];
$archivo = $_FILES['foto']['tmp_name'];

if ($archivo_n) {
    $arreglo = explode(".", $archivo_n);
    $ext = strtolower(end($arreglo));
    $dir = "../archivos/";
    $archivo_enc = md5_file($archivo);
    $fileName = "$archivo_enc.$ext";

    if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
        die("Formato de archivo inválido.");
    }
    move_uploaded_file($archivo, $dir . $fileName);
}

$sql = "INSERT INTO promociones (nombre, archivo, eliminado) VALUES (?, ?, 0)";
$stmt = $con->prepare($sql);
$stmt->bind_param("ss", $nombre, $fileName);
$stmt->execute();

header("Location: promociones_lista.php");
exit;
?>
