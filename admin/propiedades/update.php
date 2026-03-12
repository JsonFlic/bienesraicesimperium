<?php
require '../../includes/app.php'; 
$auth = Autenticado();

// permitir Admin Y Vendedor
if (!$auth || ($_SESSION['rol'] !== 'admin' && $_SESSION['rol'] !== 'vendedor')) {
    header('Location: /bienesraices/index.php');
    exit; 
}

// Validar ID
$id = $_GET['id'];
$id = filter_var($id, FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: /bienesraices/admin/index.php');
}

$db = conectarBD();

// Obtener propiedad
$consulta = "SELECT * FROM propiedades WHERE id = {$id}";
$resultado = mysqli_query($db, $consulta);
$propiedad = mysqli_fetch_assoc($resultado);

if(!$propiedad) {
    header('Location: /bienesraices/admin/index.php');
    exit;
}

// si eres vendedor y la casa NO es tuya entonces no tienes a cceso
if($_SESSION['rol'] === 'vendedor' && $propiedad['vendedores_id'] !== $_SESSION['id']) {
    header('Location: /bienesraices/admin/index.php');
    exit;
}

// consultar vendedores (Solo Admin)
$consulta = "SELECT * FROM vendedores";
$resultadoVendedores = mysqli_query($db, $consulta);

$errores = [];

// llenar datos actuales
$titulo = $propiedad['titulo'];
$precio = $propiedad['precio'];
$descripcion = $propiedad['descripcion'];
$habitaciones = $propiedad['habitaciones'];
$wc = $propiedad['wc'];
$estacionamiento = $propiedad['estacionamiento'];
$vendedorId = $propiedad['vendedores_id'];
$imagenPropiedad = $propiedad['imagen'];
$en_oferta = $propiedad['en_oferta'] ?? '0'; // Campo oferta

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitizar
    $titulo = mysqli_real_escape_string($db, $_POST['titulo']);
    $precio = mysqli_real_escape_string($db, $_POST['precio']);
    $descripcion = mysqli_real_escape_string($db, $_POST['descripcion']);
    $habitaciones = mysqli_real_escape_string($db, $_POST['habitaciones']);
    $wc = mysqli_real_escape_string($db, $_POST['wc']);
    $estacionamiento = mysqli_real_escape_string($db, $_POST['estacionamiento']);
    $en_oferta = mysqli_real_escape_string($db, $_POST['en_oferta'] ?? '0');
    
    // Si es admin toma del post, si es vendedor mantiene el actual
    if($_SESSION['rol'] === 'admin') {
        $vendedorId = mysqli_real_escape_string($db, $_POST['vendedores_id']);
    } else {
        $vendedorId = $propiedad['vendedores_id'];
    }

    $imagen = $_FILES['imagen'];
    
    // Validaciones
    if (trim($titulo) === '') $errores[] = "El titulo es obligatorio";
    if (trim($precio) === '') $errores[] = "El precio es obligatorio";
    if (trim($descripcion) === '') $errores[] = "La descripción es obligatoria";
    if (trim($habitaciones) === '') $errores[] = "Habitaciones obligatorio";
    if (trim($wc) === '') $errores[] = "Baños obligatorio";
    if (trim($estacionamiento) === '') $errores[] = "Estacionamiento obligatorio";

    if (empty($errores)) {
        $carpetaImagenes = '../../imagenes';
        if (!is_dir($carpetaImagenes)) mkdir($carpetaImagenes);

        // Imagen Principal
        $imagenNombre = $imagenPropiedad;
        if ($imagen['name']) {
            if (file_exists($carpetaImagenes . "/" . $imagenPropiedad)) unlink($carpetaImagenes . "/" . $imagenPropiedad);
            $extension = pathinfo($imagen['name'], PATHINFO_EXTENSION);
            $nombreBase = md5(uniqid(rand(), true));
            $imagenNombre = $nombreBase . "." . $extension;
            move_uploaded_file($imagen['tmp_name'], $carpetaImagenes . "/" . $imagenNombre);
        }
        
        //imagenes extra
        $imgsExtra = ['imagen1', 'imagen2', 'imagen3'];
        $nombresExtra = [];
        
        foreach($imgsExtra as $key) {
            $nombresExtra[$key] = $propiedad[$key]; // Por defecto, la que ya tenía
            if(isset($_FILES[$key]) && $_FILES[$key]['name']) {
                // Si subio una nueva, borra vieja y sube nueva
                if($propiedad[$key] && file_exists($carpetaImagenes . "/" . $propiedad[$key])) {
                    unlink($carpetaImagenes . "/" . $propiedad[$key]);
                }
                $ext = pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION);
                $nom = md5(uniqid(rand(), true)) . "." . $ext;
                move_uploaded_file($_FILES[$key]['tmp_name'], $carpetaImagenes . "/" . $nom);
                $nombresExtra[$key] = $nom;
            }
        }

        $query = "UPDATE propiedades SET 
            titulo = '{$titulo}', 
            precio = {$precio}, 
            imagen = '{$imagenNombre}', 
            descripcion = '{$descripcion}', 
            habitaciones = {$habitaciones}, 
            wc = {$wc}, 
            estacionamiento = {$estacionamiento}, 
            vendedores_id = {$vendedorId}, 
            en_oferta = '{$en_oferta}',
            imagen1 = '{$nombresExtra['imagen1']}',
            imagen2 = '{$nombresExtra['imagen2']}',
            imagen3 = '{$nombresExtra['imagen3']}'
            WHERE id = {$id}";

        $resultado = mysqli_query($db, $query);

        if ($resultado) {
            header('Location: /bienesraices/admin/index.php?resultado=2');
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Actualizar Propiedad</h1>

    <?php foreach ($errores as $error): ?>
        <div class="mensaje error"><?php echo $error ?></div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" enctype="multipart/form-data">
        <fieldset>
            <legend>Información General</legend>
            <label for="titulo">Titulo</label>
            <input type="text" id="titulo" name="titulo" value="<?php echo $titulo ?>">

            <label for="precio">Precio:</label>
            <input type="number" id="precio" name="precio" value="<?php echo $precio ?>">

            <label for="imagen">Imagen Principal:</label>
            <input type="file" id="imagen" accept="image/jpeg, image/png" name="imagen">
            <img src="/bienesraices/imagenes/<?php echo $imagenPropiedad ?>" width="100">

            <label>Imagen 1:</label><input type="file" name="imagen1">
            <?php if($propiedad['imagen1']): ?><img src="/bienesraices/imagenes/<?php echo $propiedad['imagen1']; ?>" width="100"><?php endif; ?>
            
            <label>Imagen 2:</label><input type="file" name="imagen2">
            <?php if($propiedad['imagen2']): ?><img src="/bienesraices/imagenes/<?php echo $propiedad['imagen2']; ?>" width="100"><?php endif; ?>

            <label>Imagen 3:</label><input type="file" name="imagen3">
            <?php if($propiedad['imagen3']): ?><img src="/bienesraices/imagenes/<?php echo $propiedad['imagen3']; ?>" width="100"><?php endif; ?>

            <label for="descripcion">Descripcion</label>
            <textarea id="descripcion" name="descripcion"><?php echo $descripcion ?></textarea>
        </fieldset>

        <fieldset>
            <legend>Información Propiedad</legend>
            <label for="habitaciones">Habitaciones:</label>
            <input type="number" id="habitaciones" name="habitaciones" value="<?php echo $habitaciones; ?>">

            <label for="wc">Baños:</label>
            <input type="number" id="wc" name="wc" value="<?php echo $wc ?>">

            <label for="estacionamiento">Estacionamientos:</label>
            <input type="number" id="estacionamiento" name="estacionamiento" value="<?php echo $estacionamiento ?>">

            <label for="en_oferta">¿En Oferta?</label>
            <select name="en_oferta" id="en_oferta">
                <option value="0" <?php echo $en_oferta === '0' ? 'selected' : ''; ?>>No</option>
                <option value="1" <?php echo $en_oferta === '1' ? 'selected' : ''; ?>>Sí</option>
            </select>
        </fieldset>

        <?php if($_SESSION['rol'] === 'admin'): ?>
            <fieldset>
                <legend>Vendedor</legend>
                <select name="vendedores_id">
                    <option value="">-- Seleccione --</option>
                    <?php while ($vendedor = mysqli_fetch_assoc($resultadoVendedores)): ?>
                        <option <?php echo $vendedorId == $vendedor['id'] ? 'selected' : ''; ?> value="<?php echo $vendedor['id']; ?>">
                            <?php echo $vendedor['nombre'] . " " . $vendedor['apellido']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </fieldset>
        <?php else: ?>
            <input type="hidden" name="vendedores_id" value="<?php echo $vendedorId; ?>">
        <?php endif; ?>

        <input type="submit" value="Actualizar Propiedad" class="boton">
    </form>

    <div class="botonRegresar3">
        <a href="/bienesraices/admin/index.php">Regresar</a>
    </div>
</main>

<?php incluirTemplates('footer'); ?>