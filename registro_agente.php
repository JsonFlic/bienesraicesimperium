<?php
require 'includes/app.php';
$db = conectarBD();

$errores = [];
$nombre = '';
$apellido = '';
$telefono = '';
$email = '';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($db, $_POST['apellido']);
    $telefono = mysqli_real_escape_string($db, $_POST['telefono']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    if(!$nombre) $errores[] = "El Nombre es obligatorio";
    if(!$apellido) $errores[] = "El Apellido es obligatorio";
    if(!$telefono) $errores[] = "El Teléfono es obligatorio";
    if(!$email) $errores[] = "El Email es obligatorio";
    if(!$password) $errores[] = "El Password es obligatorio";

    if(empty($errores)) {
        // Verificar si el usuario ya existe (por email)
        $query = "SELECT * FROM vendedores WHERE email = '{$email}'";
        $resultado = mysqli_query($db, $query);

        if($resultado->num_rows) {
            $errores[] = "El usuario ya existe";
        } else {
            // Hashear Password
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            // Insertar en la tabla VENDEDORES
            $query = "INSERT INTO vendedores (nombre, apellido, telefono, email, password) VALUES ('$nombre', '$apellido', '$telefono', '$email', '$passwordHash')";
            $resultado = mysqli_query($db, $query);

            if($resultado) {
                header('Location: /bienesraices/login.php');
            }
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Registro de Agente</h1>

    <?php foreach($errores as $error): ?>
        <div class="alerta error"><?php echo $error; ?></div>
    <?php endforeach; ?>

    <form method="POST" class="formulario">
        <fieldset>
            <legend>Información Personal</legend>
            
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" placeholder="Tu Nombre" id="nombre" value="<?php echo $nombre; ?>">

            <label for="apellido">Apellido:</label>
            <input type="text" name="apellido" placeholder="Tu Apellido" id="apellido" value="<?php echo $apellido; ?>">

            <label for="telefono">Teléfono:</label>
            <input type="tel" name="telefono" placeholder="Tu Teléfono" id="telefono" value="<?php echo $telefono; ?>">

            <label for="email">E-mail:</label>
            <input type="email" name="email" placeholder="Tu Email" id="email" value="<?php echo $email; ?>">

            <label for="password">Password:</label>
            <input type="password" name="password" placeholder="Tu Password" id="password">
        </fieldset>

        <input type="submit" value="Crear Cuenta de Agente" class="boton">
    </form>
    
    <div class="botonRegresar3" style="margin-top: 2rem;">
        <a href="/bienesraices/login.php">¿Ya tienes cuenta? Inicia Sesión</a>
    </div>
</main>

<?php incluirTemplates('footer'); ?>