<?php
require '../../includes/app.php'; 
$auth = Autenticado();

// permitir admin y vendedores
if (!$auth || ($_SESSION['rol'] !== 'admin' && $_SESSION['rol'] !== 'vendedor')) {
    header('Location: /bienesraices/index.php');
    exit;
}

$db = conectarBD();

// Consultar vendedores (Solo para que el admin elija)
$consulta = "SELECT * FROM vendedores";
$resultadoVendedores = mysqli_query($db, $consulta); 

// Mensajes de errores
$errores = [];

$titulo = '';
$precio = '';
$descripcion = '';
$habitaciones = '';
$wc = '';
$estacionamiento = '';
$vendedorId = '';
$en_oferta = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitizar
    $titulo = mysqli_real_escape_string($db, $_POST['titulo']);
    $precio = mysqli_real_escape_string($db, $_POST['precio']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);
    $habitaciones = mysqli_real_escape_string($db, $_POST['habitaciones']);
    $wc = mysqli_real_escape_string($db, $_POST['wc']);
    $estacionamiento = mysqli_real_escape_string($db, $_POST['estacionamiento']);
    $vendedorId = mysqli_real_escape_string($db, $_POST['vendedores_id']);
    $en_oferta = mysqli_real_escape_string($db, $_POST['en_oferta'] ?? '0');
    $creado = date('Y/m/d');

    
    $imagen = $_FILES['imagen'];
    
    // Validaciones
    if (trim($titulo) === '') $errores[] = "El campo titulo no puede ir vacío";
    if (trim($precio) === '') $errores[] = "El campo precio no puede ir vacío";
    if (trim($descripcion) === '') $errores[] = "El campo descripción no puede ir vacío";
    if (trim($habitaciones) === '') $errores[] = "El campo habitaciones no puede ir vacío";
    if (trim($wc) === '') $errores[] = "El campo baños no puede ir vacío";
    if (trim($estacionamiento) === '') $errores[] = "El campo estacionamiento no puede ir vacío";
    if (trim($vendedorId) === '') $errores[] = "El campo vendedor no puede ir vacío";
    if (!$imagen['name'] || ($imagen['error'])) $errores[] = "No existe imagen";
    
    $tamaño = 1000 * 1000;
    if ($imagen['size'] > $tamaño) $errores[] = "La imagen es muy pesada";

    if (empty($errores)) {

        // Carpetas
        $carpetaImagenes = '../../imagenes';
        if (!is_dir($carpetaImagenes)) {
            mkdir($carpetaImagenes);
        }

        // Imagen Principal
        $nombreBase = md5(uniqid(rand(), true));
        $imagenNombre = $nombreBase . ".jpg";
        move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . "/" . $imagenNombre);

        // imagenes de interiores
        $imagenes = ['imagen1', 'imagen2', 'imagen3'];
        $imagenesNombres = [];
        foreach ($imagenes as $img) {
            if ($_FILES[$img]['name']) {
                $ext = pathinfo($_FILES[$img]['name'], PATHINFO_EXTENSION);
                $nombre = md5(uniqid(rand(), true)) . ".$ext";
                move_uploaded_file($_FILES[$img]['tmp_name'], $carpetaImagenes . '/' . $nombre);
                $imagenesNombres[$img] = $nombre;
            } else {
                $imagenesNombres[$img] = ''; 
            }
        }

        
        $query = "INSERT INTO propiedades (
            titulo, precio, imagen, descripcion, habitaciones, wc, 
            estacionamiento, creado, vendedores_id, en_oferta,
            imagen1, imagen2, imagen3
        ) VALUES (
            '$titulo', '$precio', '$imagenNombre', '$descripcion', '$habitaciones', '$wc', 
            '$estacionamiento', '$creado', '$vendedorId', '$en_oferta',
            '{$imagenesNombres['imagen1']}', '{$imagenesNombres['imagen2']}', '{$imagenesNombres['imagen3']}'
        )";

        $resultado = mysqli_query($db, $query);

        if ($resultado) {
            header('Location: /bienesraices/admin/index.php?resultado=1');
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Crear Propiedad</h1> 
    
    <?php foreach ($errores as $error): ?>
        <div class="mensaje error"><?php echo $error ?></div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" enctype="multipart/form-data">
        <fieldset>
            <legend>Información General</legend>
            <label for="titulo">Titulo</label>
            <input type="text" id="titulo" name="titulo" placeholder="Titulo Propiedad" value="<?php echo $titulo ?>">

            <label for="precio">Precio:</label>
            <input type="number" id="precio" name="precio" placeholder="Precio" value="<?php echo $precio ?>">

            <label for="imagen">Imagen Principal:</label>
            <input type="file" id="imagen" accept="image/jpeg , image/png" name="imagen">

            <label>Imagen 1:</label><input type="file" name="imagen1">
            <label>Imagen 2:</label><input type="file" name="imagen2">
            <label>Imagen 3:</label><input type="file" name="imagen3">

            <label for="descripcion">Descripcion</label>
            <textarea id="descripcion" name="descripcion"><?php echo $descripcion ?></textarea>
        </fieldset>

        <fieldset>
            <legend>Información Propiedad</legend>
            <label for="habitaciones">Habitaciones:</label>
            <input type="number" id="habitaciones" name="habitaciones" placeholder="Ej : 2" value="<?php echo $habitaciones; ?>">

            <label for="wc">Baños:</label> 
            <input type="number" id="wc" name="wc" placeholder="Ej : 2" value="<?php echo $wc ?>">

            <label for="estacionamiento">Estacionamientos:</label> 
            <input type="number" id="estacionamiento" name="estacionamiento" placeholder="Ej : 2" value="<?php echo $estacionamiento ?>">
            
            <label for="en_oferta">¿En Oferta?</label>
            <select name="en_oferta" id="en_oferta">
                <option value="0">No</option>
                <option value="1">Sí</option>
            </select>
        </fieldset>

        <?php if($_SESSION['rol'] === 'admin'): ?>
            <fieldset>
                <legend>Vendedor</legend>
                <select name="vendedores_id"> 
                    <option value="">-- Seleccione --</option>
                    <?php while ($vendedor = mysqli_fetch_assoc($resultadoVendedores)): ?>
                        <option <?php echo $vendedorId === $vendedor['id'] ? 'selected' : ''; ?> value="<?php echo $vendedor['id']; ?>">
                            <?php echo $vendedor['nombre'] . " " . $vendedor['apellido']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </fieldset>
        <?php else: ?>
            <input type="hidden" name="vendedores_id" value="<?php echo $_SESSION['id']; ?>">
        <?php endif; ?>

        <input type="submit" value="Crear Propiedad" class="boton">
    </form>

    <div class="botonRegresar3">
        <a href="/bienesraices/admin/index.php">Regresar</a>
    </div>
</main>

<?php incluirTemplates('footer'); ?>