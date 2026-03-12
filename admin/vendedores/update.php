<?php
require '../../includes/app.php';

$auth = Autenticado(); // Esto inicia la sesión

// doble verificacion:
// 1 - esta logeado (auth)
// 2- su rol es el de admin?
if (!$auth || $_SESSION['rol'] !== 'admin') {
    // si cualquiera de las 2 falla entonces lo rederigimos a la pagina inicial
    header('Location: /bienesraices/index.php');
    exit; // esto es para detener la ejecucion del script
}

// Validar ID
$id = $_GET['id'];
$id = filter_var($id, FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: /bienesraices/admin/vendedores.php');
}

$db = conectarBD();

// Obtener vendedor
$consulta = "SELECT * FROM vendedores WHERE id = {$id}";
$resultado = mysqli_query($db, $consulta);
$vendedor = mysqli_fetch_assoc($resultado);

$errores = [];

$nombre = $vendedor['nombre'];
$apellido = $vendedor['apellido'];
$telefono = $vendedor['telefono'];
$descripcion = $vendedor['descripcion'] ?? ''; // Usamos ?? '' por si es null
$imagenActual = $vendedor['imagen'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitizar
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($db, $_POST['apellido']);
    $telefono = mysqli_real_escape_string($db, $_POST['telefono']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);

    // Validar
    if (trim($nombre) === '') $errores[] = "El Nombre es obligatorio";
    if (trim($apellido) === '') $errores[] = "El Apellido es obligatorio";
    if (trim($telefono) === '') $errores[] = "El Teléfono es obligatorio";
    if (trim($descripcion) === '') $errores[] = "La Descripción es obligatoria";

    if (empty($errores)) {
        
        $carpetaImagenes = '../../imagenes';
        if (!is_dir($carpetaImagenes)) {
            mkdir($carpetaImagenes);
        }

        $nombreImagen = $imagenActual; 

        // verificar si hay imagen nueva
        $imagen = $_FILES['imagen'];

        if($imagen['name']) {
            // borrar anterior
            if($imagenActual && file_exists($carpetaImagenes . "/" . $imagenActual)) {
                 unlink($carpetaImagenes . "/" . $imagenActual);
            }

            // subir nueva
            $nombreImagen = md5(uniqid(rand(), true)) . ".jpg";
            move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . "/" . $nombreImagen);
        }

        $query = "UPDATE vendedores SET nombre = '{$nombre}', apellido = '{$apellido}', telefono = '{$telefono}', imagen = '{$nombreImagen}', descripcion = '{$descripcion}' WHERE id = {$id}";

        $resultado = mysqli_query($db, $query);

        if ($resultado) {
            header('Location: /bienesraices/admin/vendedores.php?resultado=2');
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Actualizar Vendedor</h1>

    <div class="botonRegresar3">
        <a href="/bienesraices/admin/vendedores.php">Regresar</a>
    </div>

    <?php foreach ($errores as $error): ?>
        <div class="mensaje error">
            <?php echo $error; ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" enctype="multipart/form-data">
        <fieldset>
            <legend>Información General</legend>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo $nombre; ?>">

            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" value="<?php echo $apellido; ?>">

            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono" value="<?php echo $telefono; ?>">

            <label for="imagen">Fotografía:</label>
            <input type="file" id="imagen" accept="image/jpeg, image/png" name="imagen">

            <?php if($imagenActual): ?>
                <img src="/bienesraices/imagenes/<?php echo $imagenActual; ?>" class="imagen-small" style="width: 150px; margin-top: 1rem; border-radius: 10px;">
            <?php endif; ?>

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion"><?php echo $descripcion; ?></textarea>
        </fieldset>

        <input type="submit" value="Guardar Cambios" class="boton">
    </form>
</main>

<?php
incluirTemplates('footer');
?>