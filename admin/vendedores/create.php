<?php

require '../../includes/app.php';

$auth = Autenticado();

// doble verificacion:
// 1 - esta logeado (auth)
// 2- su rol es el de admin?
if (!$auth || $_SESSION['rol'] !== 'admin') {
    // si cualquiera de las 2 falla entonces lo rederigimos a la pagina inicial
    header('Location: /bienesraices/index.php');
    exit; // esto es para detener la ejecucion del script
}
$db = conectarBD();



//mensajes de errores para validacion del formulario
$errores = [];


$nombre = '';
$apellido = '';
$telefono = '';

//codigo despues de enviar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitizamos las nuevas variables
    $nombre = mysqli_real_escape_string($db, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($db, $_POST['apellido']);
    $telefono = mysqli_real_escape_string($db, $_POST['telefono']);



    // vlidamos los nuevos campos
    if (trim($nombre) === '') {
        $errores[] = "El campo nombre no puede ir vacío";
    }
    if (trim($apellido) === '') {
        $errores[] = "El campo apellido no puede ir vacío";
    }
    if (trim($telefono) === '') {
        $errores[] = "El campo teléfono no puede ir vacío";
    }
    


    //revisar que el arreglo de los errores esten vacios
    if (empty($errores)) {



        $query = "INSERT INTO vendedores (nombre, apellido, telefono) 
                  VALUES ('$nombre', '$apellido', '$telefono')";

        $resultado = mysqli_query($db, $query);

        if ($resultado) {
          
            header('Location: /bienesraices/admin/vendedores.php?resultado=1');
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>Crear Vendedor</h1> <?php foreach ($errores as $error): ?>
        <div class="mensaje error">
            <?php echo $error ?>
        </div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" action="/bienesraices/admin/vendedores/create.php">
        <fieldset>
            <legend>Informacion General</legend>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" placeholder="Nombre Vendedor" value="<?php echo $nombre; ?>">

            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" placeholder="Apellido Vendedor" value="<?php echo $apellido; ?>">

            <label for="telefono">Teléfono:</label>
            <input type_text" id="telefono" name="telefono" placeholder="Teléfono" value="<?php echo $telefono; ?>">

        </fieldset>
        
        <input type="submit" value="Crear Vendedor" class="boton"> </form>

    <div class="botonRegresar3">
        <a href="/bienesraices/admin/vendedores.php">Regresar</a>
    </div>

</main>

<?php
incluirTemplates('footer');
?>