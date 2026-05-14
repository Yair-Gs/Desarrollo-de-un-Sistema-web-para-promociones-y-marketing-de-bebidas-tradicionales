<?php
session_start();
require_once '../config/conexion.php';

$conexion_obj = new Conexion();
$conexion = $conexion_obj->getConexion();

// Verificar si se solicita anular un pedido
if (isset($_GET['anular'])) {
    $pedido_id = intval($_GET['anular']);
    $usuario_id = $_SESSION['usuario_id'];

    // Cambiar el estado del pedido a "anulado" solo si pertenece al usuario actual
    $consulta_anular = "UPDATE pedidos SET estado = 'anulado' WHERE id = $pedido_id AND usuario_id = $usuario_id";
    $conexion->query($consulta_anular);
    header("Location: mis_pedidos.php");
    exit();
}

// Obtener los pedidos del cliente
$consulta_pedidos = "
    SELECT p.id, p.estado, p.con_dni, p.fecha, 
           GROUP_CONCAT(pr.nombre SEPARATOR ', ') as productos
    FROM pedidos p
    JOIN pedido_productos pp ON p.id = pp.pedido_id
    JOIN productos pr ON pp.producto_id = pr.id
    WHERE p.usuario_id = {$_SESSION['usuario_id']}
    GROUP BY p.id
    ORDER BY p.fecha DESC
";
$resultado_pedidos = $conexion->query($consulta_pedidos);

?>

<!DOCTYPE html>
<html>
<head>
<title>Mis Pedidos</title>
<link rel="stylesheet" href="./styles.css">
</head>
<body>
<header>
			<div class="container-hero">
				<div class="container hero">
					<div class="customer-support">
						<a href="../logout.php">
							<i class="fa-solid fa-door-open"></i></a>
						<div class="content-customer-support">
							<span class="text">Bienvenido</span>
							<span class="number"><?php echo $_SESSION['nombre']; ?></span>
						</div>
					</div>
					<div class="container-logo">
						<img src="./img/logo_1.png" alt="" class="jhon">
						<h1 class="logo"><a href="/">Licorería Clinton</a></h1>
					</div>

					<div class="container-user">
						<a href="mis_pedidos.php">
							<i class="fa-solid fa-user"></i></a>
						<a href="carrito.php">
							<i class="fa-solid fa-basket-shopping"></i></a>
						<span class="text"></span>
						<span class="number"></span>
					</div>
				</div>
			</div>
			</div>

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
		</header>

    <table border="1">
        <thead>
            <tr>
                <th>ID Pedido</th>
                <th>Productos</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($pedido = $resultado_pedidos->fetch_assoc()): ?>
            <tr>
                <td><?php echo $pedido['id']; ?></td>
                <td><?php echo $pedido['productos']; ?></td>
                <td><?php echo ucfirst($pedido['estado']); ?></td>
                <td><?php echo $pedido['fecha']; ?></td>
                <td>
                    <?php if ($pedido['estado'] === 'pendiente'): ?>
                        <a href="?anular=<?php echo $pedido['id']; ?>" onclick="return confirm('¿Está seguro de anular este pedido?');">Anular</a>
                    <?php else: ?>
                        Sin acciones
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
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

		<script src="https://kit.fontawesome.com/a6adfefee0.js" crossorigin="anonymous"></script>
		<script src="cliet.js"></script>

</body>
</html>
