<?php
//empleados_actualiza.php
require "funciones/conecta.php";
$con = conecta();

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$apellidos = $_POST['apellidos'];
$correo = $_POST['correo'];
$pass = $_POST['pass'];
$rol = $_POST['rol'];
$archivo_n = $_FILES['archivo']['name'];
$archivo = $_FILES['archivo']['tmp_name'];

// Comprobar si el correo ya existe
$sql = "SELECT id FROM empleados WHERE correo = ? AND id != ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("si", $correo, $id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Si el correo ya existe, regresamos al formulario con un mensaje de error
    session_start();
    $_SESSION['error'] = 'El correo ya está registrado. Por favor, elige otro.';
    $_SESSION['datos'] = $_POST;
    header("Location: empleados_editar.php?id=$id");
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
    $fileName = $_POST['archivo_actual']; 
    $archivo_n = $_POST['archivo_nombre_actual'];
}

// Actualizar empleado
$passEnc = $pass ? md5($pass) : ''; 
$passSQL = $passEnc ? ", pass='$passEnc'" : ''; 

$sql = "UPDATE empleados 
        SET nombre='$nombre', apellidos='$apellidos', correo='$correo', rol=$rol, archivo='$fileName', archivo_n='$archivo_n' $passSQL 
        WHERE id=$id";

if ($con->query($sql)) {
    header("Location: empleados_lista.php");
} else {
    echo "Error al actualizar empleado: " . $con->error;
}
?>
