<?php



require 'includes/app.php';


incluirTemplates('header', $inicio = true);



?>

<main class="contenedor">
    <h1>CONOCE IMPERIUM BIENES RAICES</h1> <br>
    <div class="nosotros">
        <p>Bienvenido a Imperium Bienes Raíces. Creemos que encontrar tu próximo hogar debería ser una experiencia emocionante, no una fuente de preocupación.

            Sabemos que, allá afuera, el miedo a las estafas inmobiliarias es real. Por eso decidimos cambiar las reglas del juego. Fundamos Imperium con la convicción de que la seguridad no es un lujo, sino un derecho de cada cliente.

            Más que una inmobiliaria, somos tu filtro de seguridad. Hemos creado un entorno protegido donde tú puedes relajarte mientras nosotros nos encargamos de la validación. Nuestro estricto protocolo de verificación asegura que solo tratas con agentes legítimos y profesionales. Eliminamos a los impostores de la ecuación para que tú solo te concentres en elegir la casa de tus sueños.
        </p>

        <div class="nosotros-imagen">
            <img src="build/img/pexels-rdne-8292835.jpg" alt="">
        </div>
    </div>

    <div class="porqueNosotros">
        <h1>POR QUE ELEGIR IMPERIUM?</h1>
        <p>En nuestro sitio web, todos nuestros agentes inmobiliarios son verificados para darte la
            seguridad que necesitas. Cada uno de ellos cuenta con experiencia , conocimiento del mercado
            y el compromiso de acompañarte en cada paso del proceso de compra, venta o renta de tu propiedad,
            brindándote confianza, transparencia y atención personalizada.
        </p>

        <div class="nosotros-imagen">
            <img src="build/img/pexels-pavel-danilyuk-7937684.jpg" alt="">
        </div>


    </div>


</main>


<section class="seccion contenedor">
    <h2>Casas y Departamentos Destacadas</h2>

    <?php
    $limite = 3;
    include 'includes/templates/anuncios.php';


    ?>



    <div class="botonRegresar3">
        <a href="anuncios.php" class="botonRegresar2">Ver Todas</a>

    </div>







</section>



<section class="imagen-contacto">
    <h2>Necesitas atencion personalizada?</h2>
    <p>LLena el formulario de contacto y un asesor se contactara contigo a la brevedad</p>
    <div class="botonRegresar3">
        <a href="contacto.php" class="botonRegresar3">Contactanos</a>
    </div>
</section>

<?php


include './includes/templates/footer.php';



?>