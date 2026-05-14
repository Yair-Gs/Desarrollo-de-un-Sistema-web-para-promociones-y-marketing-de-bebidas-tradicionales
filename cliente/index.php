<?php
session_start();
require_once '../config/conexion.php';

// Verificar si es cliente
if ($_SESSION['rol'] != 1) {
	header("Location: ../login.php");
	exit();
}

$conexion_obj = new Conexion();
$conexion = $conexion_obj->getConexion();

// Filtro por categoría
$categoria = isset($_GET['categoria']) ? $conexion->real_escape_string($_GET['categoria']) : '';

// Modificar consulta de productos para no duplicar los de promoción
$consulta_productos = $categoria
	? "SELECT * FROM productos WHERE categoria = '$categoria' AND promocion = 0"
	: "SELECT * FROM productos WHERE promocion = 0";

$resultado_productos = $conexion->query($consulta_productos);

// Obtener categorías disponibles
$consulta_categorias = "SELECT DISTINCT categoria FROM productos";
$categorias = $conexion->query($consulta_categorias);

// Modificar consulta de promociones para evitar duplicidades
$consulta_promociones = $categoria
	? "SELECT * FROM productos WHERE promocion = 1 AND categoria = '$categoria' LIMIT 4"
	: "SELECT * FROM productos WHERE promocion = 1 LIMIT 4";
$promociones = $conexion->query($consulta_promociones);
?>

<!DOCTYPE html>
<html>

<head>
	<title>Bienvenido - Tienda Online</title>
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


				</nav>
			</div>
		</header>

		<section class="banner">
			<video autoplay muted loop id="background-video">
				<source src="./img/video_logo.mp4" type="video/mp4">
			</video>
			<div class="content-banner">
				<p>No apto para menores</p>
				<h2>BEBIDAS <br />TRADICIONALES</h2>
				<a href="#">Comprar ahora</a>
			</div>
		</section>

		<main class="main-content">
			<section class="container container-features">
				<div class="card-feature">
					<i class="fa-solid fa-motorcycle"></i>
					<div class="feature-content">
						<span>Envío gratuito</span>
						<p>En pedido superior a 60s/</p>
					</div>
				</div>
				<div class="card-feature">
					<i class="fa-solid fa-wallet"></i>
					<div class="feature-content">
						<span>Contrareembolso</span>
						<p>100% garantía de devolución de dinero</p>
					</div>
				</div>
				<div class="card-feature">
					<i class="fa-solid fa-gift"></i>
					<div class="feature-content">
						<span>Regalo especial</span>
						<p>Ofrece bonos especiales con regalo</p>
					</div>
				</div>
				<div class="card-feature">
					<i class="fa-solid fa-headset"></i>
					<div class="feature-content">
						<span>Servicio al cliente 24/7</span>
						<p>LLámenos 24/7 al 123-456-7890</p>
					</div>
				</div>
			</section>

			<section class="container top-categories">
				<h1 class="heading-1">Mejores Categorías</h1>
				<div class="container-categories">
					<div class="card-category category-moca">
						<p>Comida Rapida</p>
						<span>Ver más</a></span>
					</div>
					<div class="card-category category-expreso">
						<p>Alcohol</p>
						<span>Ver más</span>
					</div>
				</div>
			</section>



			<section class="container top-products">
				<h1 class="heading-1">Productos</h1>

				<div class="container-options">
					<a href="index.php" class="categoria-link">Todos</a>
					<?php while ($cat = $categorias->fetch_assoc()): ?>
						<a href="index.php?categoria=<?php echo $cat['categoria']; ?>" class="categoria-link">
							<?php echo ucfirst($cat['categoria']); ?>
						</a>
					<?php endwhile; ?>
				</div>

				<div class="container-products">
					<div class="scroll-container">
						<button class="scroll-left"><i class="fa-solid fa-chevron-left"></i></button> <!-- Flecha izquierda -->

						<div class="products-wrapper">
							<?php while ($producto = $resultado_productos->fetch_assoc()): ?>
								<div class="card-product">
									<div class="container-img">
										<img class="mejorproducto1" src="../uploads/imagenes_productos/<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre']; ?>">
										<span class="discount">-13%</span>
										<div class="button-group">
											<span><i class="fa-regular fa-eye"></i></span>
											<span><i class="fa-regular fa-heart"></i></span>
											<span><i class="fa-solid fa-code-compare"></i></span>
										</div>
									</div>
									<div class="content-card-product">
										<div class="stars">
											<i class="fa-solid fa-star"></i>
											<i class="fa-solid fa-star"></i>
											<i class="fa-solid fa-star"></i>
											<i class="fa-solid fa-star"></i>
											<i class="fa-regular fa-star"></i>
										</div>
										<h3><?php echo $producto['nombre']; ?></h3>
										<p><?php echo $producto['descripcion']; ?></p>
										<p class="price">Precio: s/<?php echo $producto['precio']; ?></p>
										<form action="carrito.php" method="POST">
											<input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
											<input type="hidden" name="accion" value="agregar">
											<button class="add-cart" type="submit">
												<i class="fa-solid fa-basket-shopping"></i>
											</button>
										</form>
									</div>
								</div>
							<?php endwhile; ?>
						</div>

						<button class="scroll-right"><i class="fa-solid fa-chevron-right"></i></button> <!-- Flecha derecha -->

					</div>
				</div>

			</section>




			<section class="gallery">
				<img
					src="../cliente//img/visual_3.jpeg"
					alt="Gallery Img1"
					class="gallery-img-1" /><img
					src="../cliente//img/visual_2.jpeg"
					alt="Gallery Img2"
					class="gallery-img-2" /><img
					src="../cliente//img/visual_1.jpeg"
					alt="Gallery Img3"
					class="gallery-img-3" /><img
					src="../cliente//img/visual_5.webp"
					alt="Gallery Img4"
					class="gallery-img-4" /><img
					src="../cliente//img/visual_4.jpeg"
					alt="Gallery Img5"
					class="gallery-img-5" />
			</section>


			<section class="container specials">
				<h2 class="heading-1">Mejores Productos</h2>



				<div class="container-products">
					<div class="scroll-container">
						<button class="flecha-izquierda"><i class="fa-solid fa-chevron-left"></i></button> <!-- Flecha izquierda -->
						<div class="products-wrapper">
							<?php while ($producto = $promociones->fetch_assoc()): ?>
								<div class="card-product">
									<div class="container-img">
										<img class="mejorproducto1" src="../uploads/imagenes_productos/<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre']; ?>">
										<span class="discount">-13%</span>
										<div class="button-group">
											<span><i class="fa-regular fa-eye"></i></span>
											<span><i class="fa-regular fa-heart"></i></span>
											<span><i class="fa-solid fa-code-compare"></i></span>
										</div>
									</div>
									<div class="content-card-product">
										<div class="stars">
											<i class="fa-solid fa-star"></i>
											<i class="fa-solid fa-star"></i>
											<i class="fa-solid fa-star"></i>
											<i class="fa-solid fa-star"></i>
											<i class="fa-regular fa-star"></i>
										</div>
										<h3><?php echo $producto['nombre']; ?></h3>
										<p class="price">Precio: s/<?php echo $producto['precio']; ?></p>
										<form action="carrito.php" method="POST">
											<input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
											<button class="add-cart" type="submit">
												<i class="fa-solid fa-basket-shopping"></i>
											</button>
										</form>
									</div>
								</div>
							<?php endwhile; ?>
						</div>
						<!-- Flecha de desplazamiento -->
						<button class="flecha-derecha"><i class="fa-solid fa-chevron-right"></i></button> <!-- Flecha derecha -->
					</div>
				</div>


			</section>



			<section class="container blogs">
				<h1 class="heading-1">Últimos Blogs</h1>

				<div class="container-blogs">
					<div class="card-blog">
						<div class="container-img">
							<img src="../cliente/img/certificado.jpg"  alt="Imagen Blog 1" />
							<div class="button-group-blog">
								<span>
									<i class="fa-solid fa-magnifying-glass"></i>
								</span>
								<span>
									<i class="fa-solid fa-link"></i>
								</span>
							</div>
						</div>
						<div class="content-blog">
							<h3>Certificado</h3>
							<span>29 Noviembre 2022</span>
							<p>
							La licorería cuenta con un certificado que garantiza la autenticidad, calidad y legalidad de sus productos, fortaleciendo la confianza del cliente.
							</p>
							<div class="btn-read-more">Leer más</div>
						</div>
					</div>
					<div class="card-blog">
						<div class="container-img">
							<img src="../cliente/img/historia.jpeg" alt="Imagen Blog 2" />
							<div class="button-group-blog">
								<span>
									<i class="fa-solid fa-magnifying-glass"></i>
								</span>
								<span>
									<i class="fa-solid fa-link"></i>
								</span>
							</div>
						</div>
						<div class="content-blog">
							<h3>Historia</h3>
							<span>21 Enero 2019</span>
							<p>
							La licorería clinton es una empresa familiar que desde hace 8 años brinda variedad, servicio y sobre todo garantía en cada una de las botellas que vende.
							</p>
							<div class="btn-read-more">Leer más</div>
						</div>
					</div>
					<div class="card-blog">
						<div class="container-img">
							<img src="../cliente/img/promociones.webp" alt="Imagen Blog 3" />
							<div class="button-group-blog">
								<span>
									<i class="fa-solid fa-magnifying-glass"></i>
								</span>
								<span>
									<i class="fa-solid fa-link"></i>
								</span>
							</div>
						</div>
						<div class="content-blog">
							<h3>Promociones</h3>
							<span>-- Mayo 2025</span>
							<p>
							La licorería ofrece descuentos especiales, promociones por temporadas, combos exclusivos y precios preferenciales en compras al por mayor.
							</p>
							<div class="btn-read-more">Leer más</div>
						</div>
					</div>
				</div>
			</section>
		</main>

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