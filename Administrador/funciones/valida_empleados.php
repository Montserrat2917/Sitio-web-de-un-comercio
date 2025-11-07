<?php
    //valida_empleados.php
    session_start();

    require "conecta.php";
    $con = conecta();

    //cacha variables 
    $correo = $_REQUEST['correo'];
    $pass = $_REQUEST['pass'];
    $passEnc = md5($pass);

    $sql = "SELECT * FROM empleados WHERE correo = '$correo' AND pass = '$passEnc' AND eliminado = 0";
    $res = $con->query($sql);
    $num = $res->num_rows;

    if($num == 1){ 
        $row	= $res->fetch_array();
        $id 	= $row["id"];
        $nombre = $row["nombre"].' '.$row["apellidos"];
        $correo	= $row["correo"];
        
        $_SESSION['idUser'] 	= $id;
        $_SESSION['nombreUser'] = $nombre;
        $_SESSION['correoUser'] = $correo;
    }
    
    echo $num;
?>