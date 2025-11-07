<?php
    // actualizarCarrito.php
    session_start();
    require 'funciones/conecta.php';

    $conn = conecta();

    if (isset($_POST['idPedidoProducto'], $_POST['cantidad'])) {
        $idPedidoProducto = $_POST['idPedidoProducto'];
        $nuevaCantidad = $_POST['cantidad'];

        // Validar que la cantidad es mayor que 0
        if ($nuevaCantidad > 0) {
            // Obtener el ID del producto asociado al pedido
            $sqlProductoPedido = "SELECT pp.id_producto, p.stock FROM pedidos_productos pp
                                  INNER JOIN productos p ON pp.id_producto = p.id
                                  WHERE pp.id = ?";
            $stmtProductoPedido = $conn->prepare($sqlProductoPedido);
            $stmtProductoPedido->bind_param("i", $idPedidoProducto);
            $stmtProductoPedido->execute();
            $resultProductoPedido = $stmtProductoPedido->get_result();
            $productoPedido = $resultProductoPedido->fetch_assoc();

            if (!$productoPedido) {
                echo json_encode(['success' => false, 'message' => 'Producto no encontrado en el carrito']);
                exit;
            }

            $idProducto = $productoPedido['id_producto'];
            $stockDisponible = $productoPedido['stock'];

            // Verificar si la cantidad solicitada no supera el stock disponible
            if ($nuevaCantidad > $stockDisponible) {
                echo json_encode(['success' => false, 'message' => 'La cantidad solicitada supera el stock disponible']);
                exit;
            }

            // Actualizar la cantidad en la base de datos
            $sql = "UPDATE pedidos_productos SET cantidad = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $nuevaCantidad, $idPedidoProducto);

            if ($stmt->execute()) {
                // Obtener el costo unitario y calcular el subtotal
                $sqlProducto = "SELECT p.costo FROM productos p WHERE p.id = ?";
                $stmtProducto = $conn->prepare($sqlProducto);
                $stmtProducto->bind_param("i", $idProducto);
                $stmtProducto->execute();
                $resultProducto = $stmtProducto->get_result();
                $producto = $resultProducto->fetch_assoc();

                $subtotal = $producto['costo'] * $nuevaCantidad;

                // Responder con el nuevo subtotal
                echo json_encode(['success' => true, 'subtotal' => number_format($subtotal, 2)]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al actualizar la cantidad']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'La cantidad debe ser mayor que cero']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    }
?>
