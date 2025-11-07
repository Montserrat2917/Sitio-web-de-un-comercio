<?php
//verificar_correo.php
require "funciones/conecta.php";
$con = conecta();

$correo = $_REQUEST['correo'];
$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;

$sql = "SELECT id FROM empleados WHERE correo = ? AND id != ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("si", $correo, $id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo 'existe';
} else {
    echo 'disponible';
}

$stmt->close();
$con->close();
?>
