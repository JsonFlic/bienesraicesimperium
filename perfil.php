<?php
require 'includes/app.php';
$db = conectarBD();
$auth = Autenticado();

// Solo Clientes
if (!$auth || $_SESSION['rol'] !== 'cliente') {
    header('Location: /bienesraices/index.php');
    exit;
}

$idUsuario = $_SESSION['id'];
$errores = [];

// Obtener datos actuales
$query = "SELECT * FROM clientes WHERE id = {$idUsuario}";
$resultado = mysqli_query($db, $query);
$cliente = mysqli_fetch_assoc($resultado);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($db, $_POST['apellido']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = $_POST['password']; // No sanitizar todavia para no romper el hash
    
    // Imagen
    $imagen = $_FILES['imagen'];

    if(!$nombre) $errores[] = "El nombre es obligatorio";
    if(!$apellido) $errores[] = "El apellido es obligatorio";
    if(!$email) $errores[] = "El email es obligatorio";

    if (empty($errores)) {
        // subir Imagen
        $nombreImagen = $cliente['imagen']; // Mantener la actual por defecto

        if($imagen['name']) {
            $carpetaImagenes = 'imagenes/';
            if(!is_dir($carpetaImagenes)) { mkdir($carpetaImagenes); }

            // Borrar previa
            if($cliente['imagen'] && file_exists($carpetaImagenes . $cliente['imagen'])) {
                unlink($carpetaImagenes . $cliente['imagen']);
            }

            $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";
            move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen);
        }

        // Password 
        $queryPass = "";
        if($password) {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $queryPass = ", password = '{$passwordHash}'";
        }

        //  Actualizar BD
        $query = "UPDATE clientes SET nombre = '{$nombre}', apellido = '{$apellido}', email = '{$email}', imagen = '{$nombreImagen}' {$queryPass} WHERE id = {$idUsuario}";
        
        $resultado = mysqli_query($db, $query);

        if ($resultado) {
            header('Location: /bienesraices/perfil.php?resultado=1');
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Mi Perfil</h1>

    <?php if(isset($_GET['resultado'])): ?>
        <p class="alerta exito">Perfil Actualizado Correctamente</p>
    <?php endif; ?>

    <?php foreach($errores as $error): ?>
        <div class="alerta error"><?php echo $error; ?></div>
    <?php endforeach; ?>

    <form method="POST" class="formulario" enctype="multipart/form-data">
        <fieldset>
            <legend>Tus Datos</legend>
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <?php if($cliente['imagen']): ?>
                    <img src="/bienesraices/imagenes/<?php echo $cliente['imagen']; ?>" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 0 auto;">
                <?php else: ?>
                    <div style="width: 150px; height: 150px; background: #eee; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center;">Sin Foto</div>
                <?php endif; ?>
            </div>

            <label>Cambiar Foto:</label>
            <input type="file" name="imagen" accept="image/jpeg, image/png">

            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo $cliente['nombre']; ?>">

            <label>Apellido:</label>
            <input type="text" name="apellido" value="<?php echo $cliente['apellido']; ?>">

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $cliente['email']; ?>">

            <label>Cambiar Contraseña (Dejar vacío si no deseas cambiarla):</label>
            <input type="password" name="password">
        </fieldset>

        <input type="submit" value="Guardar Cambios" class="boton">
    </form>
    
    <div class="botonRegresar3">
        <a href="/bienesraices/index.php">Volver al Inicio</a>
    </div>
</main>

<?php incluirTemplates('footer'); ?>