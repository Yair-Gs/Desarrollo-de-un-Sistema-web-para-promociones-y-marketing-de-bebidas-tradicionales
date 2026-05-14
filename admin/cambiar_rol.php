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

// Procesar cambio de rol
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $conexion->real_escape_string($_POST['usuario_id']);
    $nuevo_rol = intval($_POST['rol']);

    $actualizar = "UPDATE usuarios SET rol = $nuevo_rol WHERE id = $usuario_id";
    $conexion->query($actualizar);
}

// Obtener todos los usuarios
$consulta_usuarios = "SELECT id, nombre, correo, rol FROM usuarios WHERE rol != 2";
$resultado_usuarios = $conexion->query($consulta_usuarios);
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
        <div class="row">
            <?php while($usuario = $resultado_usuarios->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title">ID: <?php echo $usuario['id']; ?></h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Nombre:</strong> <?php echo $usuario['nombre']; ?></p>
                            <p><strong>Correo:</strong> <?php echo $usuario['correo']; ?></p>
                            <p><strong>Rol Actual:</strong> <?php echo $usuario['rol'] == 1 ? 'Cliente' : 'Otro'; ?></p>
                            <form method="POST" action="">
                                <input type="hidden" name="usuario_id" value="<?php echo $usuario['id']; ?>">
                                <div class="form-group">
                                    <label for="rol_<?php echo $usuario['id']; ?>">Cambiar Rol</label>
                                    <select name="rol" id="rol_<?php echo $usuario['id']; ?>" class="form-control">
                                        <option value="1" <?php echo $usuario['rol'] == 1 ? 'selected' : ''; ?>>Cliente</option>
                                        <option value="2" <?php echo $usuario['rol'] == 2 ? 'selected' : ''; ?>>Administrador</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary mt-2">Cambiar Rol</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</main>
    </div>
    </body>

</html>
