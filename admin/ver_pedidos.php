<?php
session_start();
require_once '../config/conexion.php';

// Verificar si es administrador
if ($_SESSION['rol'] != 2) {
    header("Location: ../login.php");
    exit();
}

$conexion_obj = new Conexion();
$conexion = $conexion_obj->getConexion();

// Procesar cambio de estado de pedido
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pedido_id'])) {
    $pedido_id = $_POST['pedido_id'];
    $nuevo_estado = $_POST['estado'];

    // Actualizar estado del pedido
    $actualizar = "UPDATE pedidos SET estado = '$nuevo_estado' WHERE id = $pedido_id";
    $conexion->query($actualizar);
}

// Obtener los pedidos con detalles, incluyendo el teléfono del cliente
$consulta_pedidos = "
    SELECT p.id, u.nombre as usuario, u.telefono, p.estado, p.fecha, p.tipo_envio, p.con_dni, 
           GROUP_CONCAT(pr.nombre SEPARATOR ', ') as productos,
           SUM(pp.cantidad * pr.precio) as total, 
           SUM(pp.cantidad) as cantidad_productos
    FROM pedidos p
    JOIN usuarios u ON p.usuario_id = u.id
    JOIN pedido_productos pp ON p.id = pp.pedido_id
    JOIN productos pr ON pp.producto_id = pr.id
    GROUP BY p.id
    ORDER BY p.fecha DESC
";
$resultado_pedidos = $conexion->query($consulta_pedidos);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador Productos</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Sharp:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link rel="stylesheet" href="admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
   
</head>

<body>

    <div class="container">
        <aside>

            <div class="top">
                <div class="logo">
                    <h2>C<span class="danger">Linton</span> </h2>
                </div>

            </div>
            <!-- end top -->
            <div class="sidebar">

                <a href="index.php" class="active">
                    <span class="material-symbols-sharp">add</span>
                    <h3>Opciones</h3>
                </a>
                <a href="agregar_producto.php">
                    <span class="material-symbols-sharp">receipt_long</span>
                    <h3>Agregar Producto</h3>
                </a>
                <a href="ver_pedidos.php">
                    <span class="material-symbols-sharp">receipt_long</span>
                    <h3>Ver Pedidos</h3>
                </a>
                <a href="cambiar_rol.php">
                    <span class="material-symbols-sharp">person_outline</span>
                    <h3>Cambiar Rol de Usuarios</h3>
                </a>
                <a href="../logout.php">
                    <span class="material-symbols-sharp">logout</span>
                    <h3>Cerrar Sesión</h3>
                </a>
            </div>

        </aside>

        <main>
        <div class="container mt-4">
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID Pedido</th>
                    <th>Usuario</th>
                    <th>Teléfono</th>
                    <th>Productos</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Tipo de Envío</th>
                    <th>DNI</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($pedido = $resultado_pedidos->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $pedido['id']; ?></td>
                        <td><?php echo $pedido['usuario']; ?></td>
                        <td><?php echo $pedido['telefono']; ?></td>
                        <td><?php echo $pedido['productos']; ?></td>
                        <td><?php echo $pedido['cantidad_productos']; ?></td>
                        <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                        <td>
                            <?php echo ucfirst($pedido['estado']); ?>
                            <?php if ($pedido['estado'] === 'anulado'): ?>
                                <small class="text-danger">(Por cliente)</small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo ucfirst($pedido['tipo_envio']); ?></td>
                        <td><?php echo $pedido['con_dni'] ? $pedido['con_dni'] : 'No proporcionado'; ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="pedido_id" value="<?php echo $pedido['id']; ?>">
                                <select name="estado" class="form-control">
                                    <option value="pendiente" <?php echo $pedido['estado'] == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                    <option value="entregado" <?php echo $pedido['estado'] == 'entregado' ? 'selected' : ''; ?>>Entregado</option>
                                    <option value="anulado" <?php echo $pedido['estado'] == 'anulado' ? 'selected' : ''; ?>>Anulado</option>
                                </select>
                                <input type="submit" value="Actualizar Estado" class="btn btn-primary mt-2">
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

        </main>
    </div>
</body>
</html>