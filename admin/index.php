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

// Obtener estadísticas
$usuarios = $conexion->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
$productos = $conexion->query("SELECT COUNT(*) as total FROM productos")->fetch_assoc()['total'];
$pedidos_pendientes = $conexion->query("SELECT COUNT(*) as total FROM pedidos WHERE estado = 'pendiente'")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bebidas Tradicionales</title>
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
        <!-- --------------
        end asid
      -------------------- -->

        <!-- --------------
        start main part
      --------------- -->

        <main>
            <h1>Panel de Administración</h1>

            <div class="date">
                <input type="date">
            </div>

            <div class="insights">


                <!-- end seling -->
                <!-- start expenses -->

                <!-- end seling -->
                <!-- start seling -->

                <!-- end seling -->

            </div>
            <!-- end insights -->
            <div class="recent_order">
                <h2>Estadísticas de Administrador</h2>

                <h2>Control</h2>
                <?php if (false) { // Cambia 'false' por la condición que desees 
                ?>
                    <p>Usuarios Registrados: <?php echo $usuarios; ?></p>
                    <p>Productos Activos: <?php echo $productos; ?></p>
                    <p>Pedidos Pendientes: <?php echo $pedidos_pendientes; ?></p>
                <?php } ?>

                <canvas id="myChart" width="400" height="200"></canvas>

            </div>

        </main>
        <!------------------
         end main
        ------------------->

        <!----------------
        start right main 
      ---------------------->
        <div class="right">

            <div class="top">
                <button id="menu_bar">
                    <span class="material-symbols-sharp">menu</span>
                </button>

                <div class="theme-toggler">
                    <span class="material-symbols-sharp active">light_mode</span>
                    <span class="material-symbols-sharp">dark_mode</span>
                </div>
                <div class="profile">
                    <div class="info">
                        <span class="number"><?php echo $_SESSION['nombre']; ?></span>
                        <p>Admin</p>
                        <small class="text-muted"></small>
                    </div>
                    <div class="profile-photo">
                        <img src="../cliente/img/user_17740838.png" alt="" />
                    </div>
                </div>
            </div>

            <div class="recent_updates">
                <h2>Información</h2>
            </div>


            


            </div>




    </div>



    <script>
        var ctx = document.getElementById('myChart').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'bar', // Mantén 'bar' como tipo
            data: {
                labels: ['Usuarios Registrados', 'Productos Activos', 'Pedidos Pendientes'],
                datasets: [{
                    label: 'Cantidad',
                    data: [<?php echo $usuarios; ?>, <?php echo $productos; ?>, <?php echo $pedidos_pendientes; ?>],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)'
                    ],
                    borderColor: [
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y', // Cambia la orientación a horizontal
                scales: {
                    x: {
                        beginAtZero: true // Asegúrate de que el eje X comience en cero
                    },
                    y: {
                        beginAtZero: true // Asegúrate de que el eje Y comience en cero
                    }
                }
            }
        });
    </script>
    <script src="index.js"></script>
    <script src="https://kit.fontawesome.com/a6adfefee0.js" crossorigin="anonymous"></script>
</body>

</html>