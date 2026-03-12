<?php
require '../includes/app.php';
$auth = Autenticado();

// Seguridad , solo Vendedores (o Admin si quisiera editarsr)
if (!$auth || $_SESSION['rol'] !== 'vendedor') {
    header('Location: /bienesraices/admin/index.php');
    exit;
}

$db = conectarBD();
$idVendedor = $_SESSION['id'];
$errores = [];

// Obtener datos del Vendedor
$query = "SELECT * FROM vendedores WHERE id = {$idVendedor}";
$resultado = mysqli_query($db, $query);
$vendedor = mysqli_fetch_assoc($resultado);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($db, $_POST['apellido']);
    $telefono = mysqli_real_escape_string($db, $_POST['telefono']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']); // <--- IMPORTANTE
    $password = $_POST['password'];
    
    $imagen = $_FILES['imagen'];

    if(!$nombre) $errores[] = "El nombre es obligatorio";
    if(!$telefono) $errores[] = "El teléfono es obligatorio";

    if (empty($errores)) {
        // Imagen
        $nombreImagen = $vendedor['imagen'];
        if($imagen['name']) {
            $carpetaImagenes = '../imagenes/';
            if(!is_dir($carpetaImagenes)) { mkdir($carpetaImagenes); }
            
            if($vendedor['imagen'] && file_exists($carpetaImagenes . $vendedor['imagen'])) {
                unlink($carpetaImagenes . $vendedor['imagen']);
            }
            $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";
            move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . $nombreImagen);
        }

        // assword
        $queryPass = "";
        if($password) {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $queryPass = ", password = '{$passwordHash}'";
        }

        //  Actualizar BD
        $query = "UPDATE vendedores SET 
                  nombre = '{$nombre}', 
                  apellido = '{$apellido}', 
                  telefono = '{$telefono}', 
                  descripcion = '{$descripcion}', 
                  imagen = '{$nombreImagen}' 
                  {$queryPass} 
                  WHERE id = {$idVendedor}";
        
        $resultado = mysqli_query($db, $query);

        if ($resultado) {
            header('Location: /bienesraices/admin/perfil.php?resultado=1');
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Perfil de Agente</h1>

    <?php if(isset($_GET['resultado'])): ?>
        <p class="alerta exito">Datos Actualizados Correctamente</p>
    <?php endif; ?>

    <form method="POST" class="formulario" enctype="multipart/form-data">
        <fieldset>
            <legend>Tu Información Pública</legend>
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <?php if($vendedor['imagen']): ?>
                    <img src="/bienesraices/imagenes/<?php echo $vendedor['imagen']; ?>" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 0 auto;">
                <?php else: ?>
                    <div style="width: 150px; height: 150px; background: #eee; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center;">Sin Foto</div>
                <?php endif; ?>
            </div>

            <label>Tu Foto (Se mostrará en tus propiedades):</label>
            <input type="file" name="imagen" accept="image/jpeg, image/png">

            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo $vendedor['nombre']; ?>">

            <label>Apellido:</label>
            <input type="text" name="apellido" value="<?php echo $vendedor['apellido']; ?>">

            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?php echo $vendedor['telefono']; ?>">

            <label>Biografía / Descripción (Preséntate a tus clientes):</label>
            <textarea name="descripcion" style="height: 150px;"><?php echo $vendedor['descripcion']; ?></textarea>
        </fieldset>

        <fieldset>
            <legend>Seguridad</legend>
            <label>Cambiar Contraseña:</label>
            <input type="password" name="password" placeholder="Dejar vacío para no cambiar">
        </fieldset>

        <input type="submit" value="Actualizar Mis Datos" class="boton">
    </form>
    
    <div class="botonRegresar3">
        <a href="/bienesraices/admin/index.php">Volver al Panel</a>
    </div>
</main>

<?php incluirTemplates('footer'); ?>