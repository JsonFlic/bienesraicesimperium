<?php
//importar BD
require 'includes/app.php';
$db = conectarBD();


//Consultar BD
$query =  "SELECT * FROM propiedades LIMIT {$limite}";



//obtener resultados

$resultado = mysqli_query($db, $query);

?>









<div class="contenedor-anuncios">

    <?php while ($propiedad = mysqli_fetch_assoc($resultado)):    ?>


        <div class="anuncio">


          <picture>
                <?php if(isset($propiedad['en_oferta']) && $propiedad['en_oferta'] == '1'): ?>
                    <div class="etiqueta-oferta">¡OFERTA!</div>
                <?php endif; ?>
                
                <img loading="lazy" src="/bienesraices/imagenes/<?php echo $propiedad['imagen']; ?>" alt="anuncio1">
            </picture>

            <div class="contenido-anuncio">
                <h3><?php echo $propiedad['titulo']; ?></h3>
                <p> <?php echo $propiedad['descripcion']; ?> </p>
                <p class="precio"><?php echo "$" . $propiedad['precio']; ?></p>


                <ul class="iconos-caracteristicas">

                    <li>
                        <img loading="lazy" src="build/img/icono_wc.svg" alt="iconoWC">
                        <p> <?php echo $propiedad['wc']  ?>          </p>
                    </li>


                    <li>
                        <img loading="lazy" src="build/img/icono_dormitorio.svg" alt="iconoWC">
                        <p><?php echo $propiedad['habitaciones']  ?>  </p>
                    </li>



                    <li>
                        <img loading="lazy" src="build/img/icono_estacionamiento.svg" alt="iconoWC">
                        <p><?php echo $propiedad['estacionamiento'] ?></p>
                    </li>

                </ul>
                <a href="anuncio.php?id=<?php echo $propiedad['id'] ?>" class="boton">Mas Informacion</a>
            </div>




        </div>
    <?php endwhile; ?>






</div>