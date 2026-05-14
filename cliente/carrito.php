<?php
session_start();
require_once '../config/conexion.php';

// Verificar si es cliente
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 1) {
    header("Location: ../login.php");
    exit();
}

$conexion_obj = new Conexion();
$conexion = $conexion_obj->getConexion();

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Agregar producto al carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['producto_id'], $_POST['accion']) && $_POST['accion'] === 'agregar') {
    $producto_id = intval($_POST['producto_id']);

    // Verificar si el producto ya está en el carrito
    if (isset($_SESSION['carrito'][$producto_id])) {
        $_SESSION['carrito'][$producto_id]++;
    } else {
        $_SESSION['carrito'][$producto_id] = 1;
    }

    echo "<p style='color:green'>Producto agregado al carrito exitosamente.</p>";
}

// Realizar pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['realizar_pedido'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $tipo_envio = $conexion->real_escape_string($_POST['tipo_envio']);
    $dni = !empty($_POST['dni']) ? $conexion->real_escape_string($_POST['dni']) : null;

    $consulta_pedido = "INSERT INTO pedidos (usuario_id, tipo_envio, con_dni, estado, fecha) 
                        VALUES ($usuario_id, '$tipo_envio', '$dni', 'pendiente', NOW())";

    if ($conexion->query($consulta_pedido)) {
        $pedido_id = $conexion->insert_id;

        foreach ($_SESSION['carrito'] as $producto_id => $cantidad) {
            $producto_id = intval($producto_id);
            $cantidad = intval($cantidad);

            $consulta_detalle_pedido = "INSERT INTO pedido_productos (pedido_id, producto_id, cantidad) 
                                        VALUES ($pedido_id, $producto_id, $cantidad)";
            $conexion->query($consulta_detalle_pedido);
        }

        unset($_SESSION['carrito']);
        header("Location: mis_pedidos.php");
        exit();
    } else {
        echo "<p style='color:red'>Hubo un error al realizar el pedido.</p>";
    }
}

// Mostrar productos en el carrito
$productos_en_carrito = [];
if (!empty($_SESSION['carrito'])) {
    $producto_ids = implode(',', array_keys($_SESSION['carrito']));
    $consulta_productos = "SELECT * FROM productos WHERE id IN ($producto_ids)";
    $resultado_productos = $conexion->query($consulta_productos);

    if ($resultado_productos) {
        $productos_en_carrito = $resultado_productos->fetch_all(MYSQLI_ASSOC);
    } else {
        die("Error en la consulta SQL: " . $conexion->error);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://kit.fontawesome.com/a6adfefee0.js" crossorigin="anonymous"></script>
</head>
<body>
<header>
<div class="container-navbar">
				<nav class="navbar container">
					<i class="fa-solid fa-bars"></i>
					<ul class="menu">
						<li><a href="#">Inicio</a></li>
						<li><a href="#">Más</a></li>
						<li><a href="#">Blog</a></li>
					</ul>

					<form class="search-form">
						<input type="search" placeholder="Buscar..." />
						<button class="btn-search">
							<i class="fa-solid fa-magnifying-glass"></i>
						</button>
					</form>
				</nav>
			</div>
    <div class="container-hero">
        <div class="container hero">
            <div class="customer-support">
                <a href="../logout.php"><i class="fa-solid fa-door-open"></i></a>
                <div class="content-customer-support">
                    <span class="text">Bienvenido</span>
                    <span class="number"><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                </div>
            </div>
            <div class="container-logo">
                <h1 class="logo"><a href="/">Licorería Clinton</a></h1>
            </div>
            <div class="container-user">
                <a href="mis_pedidos.php"><i class="fa-solid fa-user"></i></a>
                <a href="carrito.php"><i class="fa-solid fa-basket-shopping"></i></a>
            </div>
        </div>
    </div>
</header>

<!-- Mostrar carrito -->
<main>
    <?php if (!empty($productos_en_carrito)): ?>
        <h3>Productos en el Carrito</h3>
        <form method="POST" action="">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total = 0; ?>
                    <?php foreach ($productos_en_carrito as $producto): 
                        $producto_id = $producto['id'];
                        $cantidad = $_SESSION['carrito'][$producto_id];
                        $subtotal = $producto['precio'] * $cantidad;
                        $total += $subtotal;
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td><?php echo $cantidad; ?></td>
                            <td>$<?php echo $producto['precio']; ?></td>
                            <td>$<?php echo $subtotal; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3">Total</td>
                        <td>$<?php echo $total; ?></td>
                    </tr>
                </tfoot>
            </table>

            <h3>Opciones de Envío</h3>
            <label><input type="radio" name="tipo_envio" value="normal" required> Envío Normal</label>
            <label><input type="radio" name="tipo_envio" value="dni"> Envío con DNI</label>
            <div id="dni_campo" style="display:none;">
                <input type="text" name="dni" placeholder="Ingrese su DNI">
            </div>
            <input type="submit" name="realizar_pedido" value="Realizar Pedido">
        </form>
    <?php else: ?>
        <p>El carrito está vacío. Agrega productos para continuar.</p>
    <?php endif; ?>
</main>

<footer>
<footer class="footer">
			<div class="container container-footer">
				<div class="menu-footer">
					<div class="contact-info">
						<p class="title-footer">Información de Contacto</p>
						<ul>
							<li>
								Dirección: 71 Pennington Lane Vernon Rockville, CT
								06066
							</li>
							<li>Teléfono: 123-456-7890</li>
							<li>Fax: 55555300</li>
							<li>EmaiL: baristas@support.com</li>
						</ul>
						<div class="social-icons">
							<a href="https://www.facebook.com/share/So19U6HwexoPm4uU/?mibextid=qi2Omg" target="_blank">
								<span class="facebook">
									<i class="fa-brands fa-facebook-f"></i>
								</span>
							</a>
							<a href="https://fontawesome.com/icons/motorcycle?f=classic&s=solid" target="_blank">
								<span class="whatsapp">
									<i class="fa-brands fa-whatsapp"></i>
								</span>
							</a>
							<a href="------" target="_blank">
								<span class="instagram">
									<i class="fa-brands fa-instagram"></i>
								</span>
							</a>
						</div>
					</div>

					<div class="information">
						<p class="title-footer">Información</p>
						<ul>
							<li><a href="#">Acerca de Nosotros</a></li>
							<li><a href="#">Información Delivery</a></li>
							<li><a href="#">Politicas de Privacidad</a></li>
							<li><a href="#">Términos y condiciones</a></li>
							<li><a href="#">Contactános</a></li>
						</ul>
					</div>

					<div class="map-container">
						<iframe class=maps src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d769.1316137941802!2d-76.93462686301324!3d-12.217116626271395!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105bb5026d2b139%3A0xa86cb89270ca1ab5!2sLicorer%C3%ADa%20Clinton!5e0!3m2!1ses!2spe!4v1726369151072!5m2!1ses!2spe" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
					</div>
				</div>

				<div class="copyright">
					<p>
						Desarrollado de mi para tu &copy; 2024
					</p>

					<img src="./img/pagos.png" class="pago1" alt="Pagos">
				</div>
			</div>
		</footer>
</footer>

<script>
document.querySelectorAll('input[name="tipo_envio"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const dniCampo = document.getElementById('dni_campo');
        dniCampo.style.display = this.value === 'dni' ? 'block' : 'none';
    });
});
</script>
</body>
</html>
