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

$db = conectarBD();

// Consultar vendedores para el Select
$consulta = "SELECT * FROM vendedores";
$resultadoVendedores = mysqli_query($db, $consulta);

$errores = [];

$vendedorId = '';
$usuario = '';
$comentario = '';
$calificacion = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $vendedorId = $_POST['vendedor_id'];
    $usuario = mysqli_real_escape_string($db, $_POST['usuario']);
    $comentario = mysqli_real_escape_string($db, $_POST['comentario']);
    $calificacion = $_POST['calificacion'];

    if (!$vendedorId) $errores[] = "Elige un vendedor";
    if (!$usuario) $errores[] = "El nombre del usuario es obligatorio";
    if (!$comentario) $errores[] = "El comentario es obligatorio";
    if (!$calificacion) $errores[] = "La calificación es obligatoria";

    if (empty($errores)) {
        $query = "INSERT INTO resenas (vendedor_id, usuario_nombre, comentario, calificacion) VALUES ('$vendedorId', '$usuario', '$comentario', '$calificacion')";

        $resultado = mysqli_query($db, $query);

        if ($resultado) {

            header('Location: /bienesraices/admin/vendedores/crear_resena.php?resultado=1');
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Agregar Reseña a Vendedor</h1>

    <?php
    $resultado = $_GET['resultado'] ?? null;
    if ($resultado == 1): ?>
        <p class="alerta exito">Reseña Agregada Correctamente</p>
    <?php endif; ?>

    <?php foreach ($errores as $error): ?>
        <div class="mensaje error"><?php echo $error; ?></div>
    <?php endforeach; ?>

    <form class="formulario" method="POST">
        <fieldset>
            <legend>Datos de la Reseña</legend>

            <label for="vendedor">Vendedor:</label>
            <select name="vendedor_id" id="vendedor">
                <option value="">-- Seleccione --</option>
                <?php while ($vendedor = mysqli_fetch_assoc($resultadoVendedores)): ?>
                    <option value="<?php echo $vendedor['id']; ?>">
                        <?php echo $vendedor['nombre'] . " " . $vendedor['apellido']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="usuario">Nombre del Cliente (Falso):</label>
            <input type="text" id="usuario" name="usuario" placeholder="Ej: María Pérez">

            <label for="calificacion">Calificación (1-5):</label>
            <input type="number" id="calificacion" name="calificacion" min="1" max="5" placeholder="Ej: 5">

            <label for="comentario">Comentario:</label>
            <textarea id="comentario" name="comentario" placeholder="Escribe una opinión positiva..."></textarea>
        </fieldset>

        <div class="botonRegresar3">
            <input type="submit" value="Guardar Reseña" class="botonRegresar3">
        </div>
    </form>

    <div class="botonRegresar3">
        <a href="/bienesraices/admin/vendedores.php">Volver al Panel</a>
    </div>
</main>

<?php
incluirTemplates('footer');
?>