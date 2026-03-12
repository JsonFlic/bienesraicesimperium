<?php
require '../includes/funciones.php';
$auth = Autenticado(); // Esto inicia la sesión

// doble verificacion:
// 1 - esta logeado (auth)
// 2- su rol es el de admin?
if (!$auth || $_SESSION['rol'] !== 'admin') {
    // si cualquiera de las 2 falla entonces lo rederigimos a la pagina inicial
    header('Location: /bienesraices/index.php');
    exit; // esto es para detener la ejecucion del script
}
//Importar la BD
require '../includes/config/database.php';
$db = conectarBD();

//Escribir el query
$query = "SELECT * FROM vendedores";

//Consultar la BD
$resultadoConsulta = mysqli_query($db, $query);

$resultado = $_GET['resultado'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];
    $id = filter_var($id, FILTER_VALIDATE_INT);

    if ($id) {

        //verificar si el vendedor tiene propiedades
        $queryPropiedades = "SELECT id FROM propiedades WHERE vendedores_id = {$id}";
        $resultadoPropiedades = mysqli_query($db, $queryPropiedades);

        // Si encontramos propiedades, detenemos todo y avisamos
        if (mysqli_num_rows($resultadoPropiedades) > 0) {
            echo "<script>alert('No puedes eliminar a este vendedor porque tiene propiedades asignadas. Primero ve a Propiedades y cambiale el vendedor a esta casas.'); window.location.href='/bienesraices/admin/vendedores.php';</script>";
        } else {
     
            //si no tiene casas

             //borramos sus reseñas
            $queryBorrarResenas = "DELETE FROM resenas WHERE vendedor_id = {$id}";
            mysqli_query($db, $queryBorrarResenas);
          
            //borramos su foto
            $queryFoto = "SELECT imagen FROM vendedores WHERE id = {$id}";
            $resultadoFoto = mysqli_query($db, $queryFoto);
            $vendedor = mysqli_fetch_assoc($resultadoFoto);

            if (isset($vendedor['imagen']) && file_exists('../imagenes/' . $vendedor['imagen'])) {
                unlink('../imagenes/' . $vendedor['imagen']);
            }

            //borramos al vendedor de la base de datos
            $query = "DELETE FROM vendedores WHERE id = {$id}";
            $resultado = mysqli_query($db, $query);

            if ($resultado) {
                header('Location: /bienesraices/admin/vendedores.php');
            }
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Panel de Administración - Vendedores</h1> <?php
                                                    if ($resultado == 1): ?>
        <p class="alerta exito">Vendedor Creado Correctamente</p>
    <?php elseif ($resultado == 2): ?>
        <p class="alerta exito">Vendedor Actualizado Correctamente</p>
    <?php endif; ?>

    <div class="botonRegresar3">
        <a href="/bienesraices/admin/vendedores/create.php">Nuevo Vendedor</a>



        <a href="/bienesraices/admin/index.php">Administrar Propiedades</a>
    </div>
    <table class="propiedades">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($vendedor = mysqli_fetch_assoc($resultadoConsulta)): ?>
                <tr>
                    <td> <?php echo $vendedor['id']; ?> </td>
                    <td> <?php echo $vendedor['nombre']; ?> </td>
                    <td> <?php echo $vendedor['apellido']; ?> </td>
                    <td> <?php echo $vendedor['telefono']; ?> </td>
                    <td>
                        <a href="/bienesraices/admin/vendedores/update.php?id=<?php echo $vendedor['id']; ?>">Actualizar</a>

                        <form method="POST" class="w-100" style="display:inline" onsubmit="return confirmarEliminacion()">
                            <input type="hidden" name="id" value="<?php echo $vendedor['id']; ?>">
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
        return confirm("¿Estás seguro que quieres eliminar este vendedor?");
    }
</script>

<?php
incluirTemplates('footer');
?>