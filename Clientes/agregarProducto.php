<?php
    //agregarProducto.php
    session_start();
    require 'funciones/conecta.php';

    $conn = conecta();

    // Verificar conexión
    if (!$conn) {
        die(json_encode(['success' => false, 'message' => 'Error al conectar a la base de datos']));
    }

    if (!isset($_SESSION['idPedido'])) {
        // Crear un nuevo pedido si no existe uno activo
        $sql = "INSERT INTO pedidos (id_cliente, status) VALUES (?, 0)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $_SESSION['idUsuario']);
        $stmt->execute();
        $_SESSION['idPedido'] = $conn->insert_id;
    }    

    // Validar datos de entrada
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['idProducto'], $data['cantidad'], $_SESSION['idPedido'])) {
        echo json_encode(['success' => false, 'message' => 'Faltan datos necesarios']);
        exit;
    }

    $idProducto = filter_var($data['idProducto'], FILTER_VALIDATE_INT);
    $cantidad = filter_var($data['cantidad'], FILTER_VALIDATE_INT);

    if (!$idProducto || !$cantidad || $cantidad < 1) {
        echo json_encode(['success' => false, 'message' => 'Datos de entrada inválidos']);
        exit;
    }

    // Obtener cantidad disponible en inventario
    $sqlStock = "SELECT stock FROM productos WHERE id = ?";
    $stmtStock = $conn->prepare($sqlStock);
    $stmtStock->bind_param("i", $idProducto);
    $stmtStock->execute();
    $resultStock = $stmtStock->get_result();

    if ($resultStock->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Producto no encontrado']);
        exit;
    }

    $stock = $resultStock->fetch_assoc()['stock'];

    // Verificar si la cantidad solicitada es mayor al stock disponible
    if ($cantidad > $stock) {
        echo json_encode(['success' => false, 'message' => 'No hay suficiente stock para agregar esa cantidad']);
        exit;
    }

    // Verificar si el producto ya está en el carrito
    $sql = "SELECT id FROM pedidos_productos WHERE id_pedido = ? AND id_producto = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $_SESSION['idPedido'], $idProducto);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Producto ya en carrito: actualizar cantidad
        $sql = "UPDATE pedidos_productos SET cantidad = cantidad + ? WHERE id_pedido = ? AND id_producto = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $cantidad, $_SESSION['idPedido'], $idProducto);
    } else {
        // Producto nuevo en carrito
        $sql = "INSERT INTO pedidos_productos (id_pedido, id_producto, cantidad) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $_SESSION['idPedido'], $idProducto, $cantidad);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Producto agregado al carrito']);
    } else {
        error_log('Error al ejecutar consulta: ' . $stmt->error);
        echo json_encode(['success' => false, 'message' => 'Error al agregar el producto']);
    }
?>
