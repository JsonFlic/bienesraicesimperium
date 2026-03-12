<?php
$inicio = true;

include './includes/templates/header.php';


?>


<section class="seccion contenedor">
    <h2>Casas Disponibles</h2>

    <?php
    $limite = 10;
    include 'includes/templates/anuncios.php';


    ?>

</section>


<?php


include './includes/templates/footer.php';



?>