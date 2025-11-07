<?php
    //valida_clientes.php
    session_start();

    require "conecta.php";
    $con = conecta();

    //cacha variables 
    $correo = $_REQUEST['correo'];
    $pass = $_REQUEST['pass'];

    $sql = "SELECT * FROM clientes WHERE correo = '$correo' AND pass = '$pass' AND eliminado = 0";
    $res = $con->query($sql);
    $num = $res->num_rows;

    if($num == 1){ 
        $row	= $res->fetch_array();
        $id 	= $row["id"];
        $nombre = $row["nombre"].' '.$row["apellidos"];
        $correo	= $row["correo"];
        
        $_SESSION['idUsuario'] 	= $id;
        $_SESSION['nombreUsuario'] = $nombre;
        $_SESSION['correoUser'] = $correo;
    }
    
    echo $num;
?>