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

// Procesar la adición de un nuevo producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['producto_id'])) {
    // Este bloque se ejecuta cuando se agrega un nuevo producto
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $categoria = $conexion->real_escape_string($_POST['categoria']);

    // CAMBIO: Validar número de promociones
    $consulta_promociones = "SELECT COUNT(*) as total_promociones FROM productos WHERE promocion = 1";
    $resultado_promociones = $conexion->query($consulta_promociones);
    $count_promociones = $resultado_promociones->fetch_assoc()['total_promociones'];

    $promocion = 0;
    if (isset($_POST['promocion'])) {
        if ($count_promociones < 4) {
            $promocion = 1;
        } else {
            $error = "Ya hay 4 productos en la sección de Mejores Productos. No se puede agregar más.";
        }
    }

    // Manejo de imagen
    $imagen = "";
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $directorio = "../uploads/imagenes_productos/";
        $nombre_imagen = uniqid() . "_" . basename($_FILES['imagen']['name']);
        $ruta_imagen = $directorio . $nombre_imagen;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_imagen)) {
            $imagen = $nombre_imagen;
        }
    }

    $consulta = "INSERT INTO productos (nombre, descripcion, precio, categoria, imagen, promocion) 
                 VALUES ('$nombre', '$descripcion', $precio, '$categoria', '$imagen', $promocion)";

    if ($conexion->query($consulta)) {
        $mensaje = "Producto agregado exitosamente";
    } else {
        $error = "Error al agregar producto: " . $conexion->error;
    }
}

// Procesar la edición de un producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['producto_id'])) {
    $producto_id = $_POST['producto_id'];
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $descripcion = $conexion->real_escape_string($_POST['descripcion']);
    $precio = $_POST['precio'];
    $categoria = $conexion->real_escape_string($_POST['categoria']);

    // CAMBIO IMPORTANTE: Limitar las promociones
    $consulta_promociones = "SELECT COUNT(*) as total_promociones FROM productos WHERE promocion = 1";
    $resultado_promociones = $conexion->query($consulta_promociones);
    $count_promociones = $resultado_promociones->fetch_assoc()['total_promociones'];

    // Verificar si ya hay 4 productos en promoción
    $promocion = 0;
    if (isset($_POST['promocion'])) {
        // Si el producto actual ya estaba en promoción, no contar para el límite
        $consulta_actual = "SELECT promocion FROM productos WHERE id = $producto_id";
        $resultado_actual = $conexion->query($consulta_actual);
        $producto_actual = $resultado_actual->fetch_assoc();

        if ($producto_actual['promocion'] == 1) {
            $promocion = 1;
        } elseif ($count_promociones < 4) {
            $promocion = 1;
        } else {
            $error = "Ya hay 4 productos en la sección de Mejores Productos. Quite un producto antes de agregar otro.";
        }
    }

    // Subir nueva imagen si se ha seleccionado una
    $imagen = $_FILES['imagen']['name'];

    if ($imagen) {
        move_uploaded_file($_FILES['imagen']['tmp_name'], "../uploads/imagenes_productos/$imagen");
        // Si hay una nueva imagen, se actualiza todo el producto con la nueva imagen
        $actualizar = "UPDATE productos SET nombre = '$nombre', descripcion = '$descripcion', precio = '$precio', categoria = '$categoria', imagen = '$imagen', promocion = $promocion WHERE id = $producto_id";
    } else {
        // Si no hay nueva imagen, solo se actualizan los campos sin cambiar la imagen
        $actualizar = "UPDATE productos SET nombre = '$nombre', descripcion = '$descripcion', precio = '$precio', categoria = '$categoria', promocion = $promocion WHERE id = $producto_id";
    }

    if ($conexion->query($actualizar)) {
        $mensaje = "Producto actualizado exitosamente";
    } else {
        $error = "Error al actualizar producto: " . $conexion->error;
    }
}

// Eliminar producto
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    // Eliminar los registros de pedido_productos que hacen referencia al producto
    $consulta_eliminar_pedidos = "DELETE FROM pedido_productos WHERE producto_id = $id";
    $conexion->query($consulta_eliminar_pedidos);

    // Eliminar el producto de la tabla productos
    $consulta_eliminar_producto = "DELETE FROM productos WHERE id = $id";
    if ($conexion->query($consulta_eliminar_producto)) {
        $mensaje = "Producto eliminado exitosamente";
    } else {
        $error = "Error al eliminar producto: " . $conexion->error;
    }
}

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
            <h1>Agregar Productos</h1>

            <?php
            if (isset($mensaje)) echo "<p style='color:green'>$mensaje</p>";
            if (isset($error)) echo "<p style='color:red'>$error</p>";
            ?>

            <!-- Formulario para agregar o editar un producto -->
            <form method="POST" action="" enctype="multipart/form-data">
                <?php if (isset($_GET['editar'])): ?>
                    <!-- Si estamos editando, mostramos el ID del producto -->
                    <?php
                    $producto_id = $_GET['editar'];
                    $consulta_producto = "SELECT * FROM productos WHERE id = $producto_id";
                    $producto = $conexion->query($consulta_producto)->fetch_assoc();
                    ?>
                    <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                <?php endif; ?>
                <input type="text" name="nombre" value="<?php echo isset($producto) ? $producto['nombre'] : ''; ?>" placeholder="Nombre del Producto" required>
                <textarea name="descripcion" placeholder="Descripción"><?php echo isset($producto) ? $producto['descripcion'] : ''; ?></textarea>
                <input type="number" name="precio" value="<?php echo isset($producto) ? $producto['precio'] : ''; ?>" step="0.01" placeholder="Precio" required>
                <select name="categoria">
                    <option value="electronica" <?php echo isset($producto) && $producto['categoria'] == 'electronica' ? 'selected' : ''; ?>>Licor</option>
                    <option value="ropa" <?php echo isset($producto) && $producto['categoria'] == 'ropa' ? 'selected' : ''; ?>>Gaseosa</option>
                    <option value="hogar" <?php echo isset($producto) && $producto['categoria'] == 'hogar' ? 'selected' : ''; ?>>Trago</option>
                </select>
                <input type="file" name="imagen" accept="image/*">
                <?php if (isset($producto) && $producto['imagen']): ?>
                    <p>Imagen actual: <img src="../uploads/imagenes_productos/<?php echo $producto['imagen']; ?>" width="100"></p>
                <?php endif; ?>
                <label>
                    <input type="checkbox" name="promocion" <?php echo isset($producto) && $producto['promocion'] ? 'checked' : ''; ?>> Mejores Productos
                </label>
                <input type="submit" value="Guardar Producto">
            </form>
                         
            <h2 class="my-4">Productos Agregados</h2>
            <h2></h2>
            <div class="container-product">
                <?php
                $consulta = "SELECT * FROM productos";
                $resultado = $conexion->query($consulta);

                while ($producto = $resultado->fetch_assoc()) {
                    echo "<div class='product-card'>";
                    echo "<img src='../uploads/imagenes_productos/{$producto['imagen']}' alt='{$producto['nombre']}'>";
                    echo "<div class='product-info'>";
                    echo "<h3>{$producto['nombre']}</h3>";
                    echo "<p>{$producto['descripcion']}</p>";
                    echo "<div class='price'>" . number_format($producto['precio'], 2) . " S/. </div>";
                    echo $producto['promocion'] ? "<span class='badge bg-success'>Sí</span>" : "<span class='badge bg-secondary'>No</span>";
                    echo "<div class='product-actions'>";
                    echo "<a href='?eliminar={$producto['id']}' class='btn btn-sm btn-danger'>Eliminar</a>";
                    echo "<a href='?editar={$producto['id']}' class='btn btn-sm btn-primary'>Editar</a>";
                    echo "</div>"; // End product-actions
                    echo "</div>"; // End product-info
                    echo "</div>"; // End product-card
                }
                ?>
            </div>


        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="index.js"></script>
</body>

</html>