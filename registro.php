<?php
require 'includes/app.php';
$db = conectarBD();

$errores = [];
$nombre = '';
$apellido = '';
$email = '';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // sanitizamos los datos
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($db, $_POST['apellido']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    // validamos los datos
    if (!$nombre) $errores[] = "El Nombre es obligatorio";
    if (!$apellido) $errores[] = "El Apellido es obligatorio";
    if (!$email) $errores[] = "El Email es obligatorio";
    if (!$password) $errores[] = "El Password es obligatorio";

    if (empty($errores)) {

        // regvisamos si el usuario existe
        $query = "SELECT * FROM clientes WHERE email = '$email'";
        $resultado = mysqli_query($db, $query);

        if ($resultado->num_rows) {
            $errores[] = "El Usuario ya está registrado";
        } else {
            // hashear contraseñas
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            // insertar en la bd
            $query = "INSERT INTO clientes (nombre, apellido, email, password) VALUES ('$nombre', '$apellido', '$email', '$passwordHash');";
            $resultado = mysqli_query($db, $query);

            if ($resultado) {
                // redirigir al usuario si se logeo correctamente
                header('Location: /bienesraices/login.php');
            }
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Crear Cuenta</h1>

    <?php foreach ($errores as $error): ?>
        <div class="alerta error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" action="registro.php">
        <fieldset>
            <legend>Información Personal</legend>

            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" placeholder="Tu Nombre" id="nombre" value="<?php echo $nombre; ?>">

            <label for="apellido">Apellido</label>
            <input type="text" name="apellido" placeholder="Tu Apellido" id="apellido" value="<?php echo $apellido; ?>">

            <label for="email">E-mail</label>
            <input type="email" name="email" placeholder="Tu Email" id="email" value="<?php echo $email; ?>">

            <label for="password">Password</label>
            <input type="password" name="password" placeholder="Tu Password" id="password">
        </fieldset>

        <input type="submit" value="Crear Cuenta" class="boton-verde">
    </form>
</main>

<?php
incluirTemplates('footer');
?>