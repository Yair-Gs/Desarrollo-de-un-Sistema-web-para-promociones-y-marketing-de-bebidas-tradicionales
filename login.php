<?php
session_start();
require_once 'config/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conexion_obj = new Conexion();
    $conexion = $conexion_obj->getConexion();

    $correo = $conexion->real_escape_string($_POST['correo']);
    $contrasena = $_POST['contraseña'];

    $consulta = "SELECT * FROM usuarios WHERE correo = '$correo' AND contraseña = '$contrasena'";
    $resultado = $conexion->query($consulta);

    if ($resultado->num_rows == 1) {
        $usuario = $resultado->fetch_assoc();
        
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];

        // Redirección según rol
        if ($usuario['rol'] == 2) {
            header("Location: admin/index.php");
        } else {
            header("Location: cliente/index.php");
        }
    } else {
        $error = "Credenciales incorrectas";
    }

    $conexion->close();
}
?>
<?php
require_once 'config/conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conexion_obj = new Conexion();
    $conexion = $conexion_obj->getConexion();

    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $correo = $conexion->real_escape_string($_POST['correo']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $contrasena = $_POST['contraseña']; // Sin hashear como solicitaste

    // Rol por defecto es 1 (cliente)
    $rol = 1;

    $consulta = "INSERT INTO usuarios (nombre, correo, telefono, contraseña, rol) 
                 VALUES ('$nombre', '$correo', '$telefono', '$contrasena', $rol)";

    if ($conexion->query($consulta)) {
        header("Location: login.php?registro=exitoso");
    } else {
        echo "Error: " . $consulta . "<br>" . $conexion->error;
    }

    $conexion->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/login_styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>

<div class="main night">

<div id="background" class="background"></div>

<div class="glass">

    <div class="register">

        <h2 class="title">Registro</h2>

        <form method="POST" class="login-form">

            <div class="mb-3">
                <label>Usuario</label>
                <input type="text" class="custom-input" name="nombre" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="correo" class="custom-input" required>
            </div>

            <div class="mb-3">
                <label>Telefono</label>
                <input type="tel" name="telefono" class="custom-input" required>
            </div>

            <div class="mb-3">
                <label>Contraseña</label>
                <input type="password" name="contraseña" class="custom-input" required>
            </div>

            <input type="submit" class="button register-button" value="Registrarse">

        </form>

    </div>

    <div class="login">

        <h2 class="title">Login</h2>

        <form method="POST" class="login-form">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" class="custom-input" name="correo" required>
            </div>

            <div class="mb-3">
                <label>Contraseña</label>
                <input type="password" class="custom-input" name="contraseña" required>
            </div>

        

            <input class="button login-button" type="submit" value="Iniciar Sesión">
            <?php if(isset($error)) echo "<p>$error</p>"; ?>
        </form>

    </div>

    <div id="cover" class="cover">

        <div class="box-info">

            <div class="night-box-info">

                <p class="mb-2">
                    ¿No tienes una cuenta?
                </p>
                <div>
                    <a href="#" class="toggle-cover">
                        Regístrate aquí
                    </a>
                </div>

            </div>

            <div class="day-box-info">

                <p class="mb-2">
                    ¿Ya tienes una cuenta?
                </p>
                <div>
                    <a href="#" class="toggle-cover">
                        Inicia sesión aquí
                    </a>
                </div>

            </div>

        </div>

    </div>

    <div class="middle-icon toggle-cover">
        <div class="icon"></div>
    </div>


</div>

</div>





    <script src="./login_funsiones.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>



</body>
</html>