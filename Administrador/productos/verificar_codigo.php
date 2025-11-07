<?php
    //verificar_codigo.php
    require "../funciones/conecta.php";
    $con = conecta();

    $codigo = $_REQUEST['codigo'];
    $id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;

    $sql = "SELECT id FROM empleados WHERE codigo = ? AND id != ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("si", $codigo, $id);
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
