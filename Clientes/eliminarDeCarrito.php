<?php
    session_start();
    require 'funciones/conecta.php';

    $conn = conecta();

    if (isset($_POST['idPedidoProducto'])) {
        $idPedidoProducto = intval($_POST['idPedidoProducto']);
        $query = "DELETE FROM pedidos_productos WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $idPedidoProducto);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar el producto']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'ID no proporcionado']);
    }

    $conn->close();
?>