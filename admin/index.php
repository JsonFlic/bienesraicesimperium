<?php
require '../includes/funciones.php';
$auth = Autenticado();

// Permitir acceso a Admin Y Vendedor
// Si no está logueado o  si su rol no es ni admin ni vendedor entonces no tiene acceso
if (!$auth || ($_SESSION['rol'] !== 'admin' && $_SESSION['rol'] !== 'vendedor')) {
    header('Location: /bienesraices/index.php');
    exit;
}

/*echo "<pre>";
var_dump($_GET);

echo "</pre>"; 
exit;

*/

//Importar la BD
require '../includes/config/database.php';
$db = conectarBD();



//Escribir el query

$idVendedor = $_SESSION['id'];
$rol = $_SESSION['rol'];

if ($rol === 'admin') {
    // El Admin ve TODAS las propiedades
    $query = "SELECT * FROM propiedades";
} else {
    // El Vendedor solo ve SUS propiedades
    $query = "SELECT * FROM propiedades WHERE vendedores_id = {$idVendedor}";
}


//Consultar la BD

$resultadoConsulta = mysqli_query($db, $query);


$resultado = $_GET['resultado'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT);  //parae evitar codigos SQL

    if ($id) {

        //eliminar archivo
        $query = "SELECT imagen FROM propiedades WHERE id = {$id}";
        $resultado = mysqli_query($db, $query);
        $propiedad = mysqli_fetch_assoc($resultado);

        unlink('../imagenes/' . $propiedad['imagen']);

        //eliminar la propiedad
        $query = "DELETE FROM propiedades WHERE id = {$id}";

        $resultado = mysqli_query($db, $query);

        if ($resultado) {
            header('Location: /bienesraices/admin/index.php');
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Panel De Administracion</h1>
    <?php
    if ($resultado == 1): ?>

        <p class="alerta exito">Propiedad Creada Correctamente</p>

    <?php elseif ($resultado == 2): ?>
        <p class="alerta exito">Propiedad Actualizada Correctamente</p>
    <?php endif            ?>


    <div class="botonRegresar3">
        <a href="/bienesraices/admin/propiedades/create.php">Nueva Propiedad</a>

        <?php if ($_SESSION['rol'] === 'admin'): ?>
            <a href="/bienesraices/admin/vendedores.php">Administrar Vendedores</a>
        <?php endif; ?>

        <?php if ($_SESSION['rol'] === 'vendedor'): ?>
            <a href="/bienesraices/admin/perfil.php">Editar Mi Perfil</a>
        <?php endif; ?>

        <a href="/bienesraices/index.php">Volver Al Inicio</a>
    </div>


    <table class="propiedades">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Imagen</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>


        <tbody>

            <?php while ($propiedad = mysqli_fetch_assoc($resultadoConsulta)):                ?>
                <tr>
                    <td> <?php echo $propiedad['id'];  ?> </td>
                    <td> <?php echo $propiedad['titulo'];  ?> </td>
                    <td>
                        <img src="/bienesraices/imagenes/<?php echo $propiedad['imagen']; ?>" class="imagen-tabla">
                    </td>

                    <td><?php echo $propiedad['precio'];  ?></td>
                    <td><a href="/bienesraices/admin/propiedades/update.php?id=<?php echo $propiedad['id']; ?>">Actualizar</a>


                        <form method="POST" class="w-100" style="display:inline" onsubmit="return confirmarEliminacion()">

                            <input type="hidden" name="id" value="<?php echo $propiedad['id']; ?>">
                            <input type="submit" value="Eliminar" class="btnEliminar">
                        </form>

                    </td>
                </tr>

            <?php endwhile ?>
        </tbody>

    </table>

</main>

<script>
    function confirmarEliminacion() {
        return confirm("¿Estás seguro que quieres eliminar esta propiedad?");
    }
</script>

<?php
incluirTemplates('footer');

?>