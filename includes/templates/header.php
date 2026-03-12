<?php

if (!isset($_SESSION)) {
    session_start();
}

$auth = $_SESSION['login'] ?? false;

if (!isset($inicio)) {
    $inicio = false; // valor por defecto
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/bienesraices/build/css/app.css?v=2.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300;400&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <title>Imperium Bienes Raíces</title>
</head>

<body>

    <header class="header <?php echo $inicio ? 'inicio' : ''; ?>  ">
        <div class="contenedor contenido-header">
            <div class="barra">
                <div class="barraImagen">
                    <img src="/bienesraices/build/img/438x438(casa blanca).png" alt="Logotipo de Imperium Bienes Raices.">
                </div>

                <div class="derecha">
                    <img class="dark-mode-boton" src="/bienesraices/build/img/dark-mode.svg">

                    <nav class="navegacion">
                        <a href="nosotros.php">Sobre Nosotros</a>
                        <a href="index.php">Inicio</a>
                        <a href="contacto.php">Contacto</a>

                   
                        <?php if ($auth): ?>
                            
                            <!-- para admin y vendedor un boton al Panel -->
                            <?php if (isset($_SESSION['rol']) && ($_SESSION['rol'] === 'admin' || $_SESSION['rol'] === 'vendedor')): ?>
                                <a href="/bienesraices/admin/index.php">Panel / Mis Propiedades</a>
                            <?php endif; ?>

                            <!-- Para cliente un Boton a su Perfil -->
                            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'cliente'): ?>
                                <a href="/bienesraices/perfil.php">Mi Perfil</a>
                            <?php endif; ?>

                            <a href="/bienesraices/cerrar-sesion.php">Cerrar Sesion</a>

                        <?php else: ?>
                            <!-- Si no esta logueado -->
                            <a href="/bienesraices/login.php">Iniciar Sesion</a>
                        <?php endif; ?>

                    </nav>
                </div>

            </div>

            <?php if ($inicio) {  ?>
                <h1>CASAS Y DEPARTAMENTOS EN VENTA CON LOS MEJORES AGENTES INMOBILIARIOS</h1>
            <?php } ?>

        </div>
    </header>