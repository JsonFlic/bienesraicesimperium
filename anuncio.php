<?php
$id = $_GET['id'];
$id = filter_var($id, FILTER_VALIDATE_INT);

if (!$id) {
  header('Location: /');
  exit;
}

require './includes/app.php';
$db = conectarBD();

// Iniciar sesion para verificar roles
if (!isset($_SESSION)) {
  session_start();
}

//  obtener propiedad
$query = "SELECT * FROM propiedades WHERE id = {$id}";
$resultado = mysqli_query($db, $query);
$propiedad = mysqli_fetch_assoc($resultado);

if (!$propiedad) {
  header('Location: /');
  exit;
}

//obtener vendedor asociado a 
$vendedorId = $propiedad['vendedores_id'];
$queryVendedor = "SELECT * FROM vendedores WHERE id = {$vendedorId}";
$resVendedor = mysqli_query($db, $queryVendedor);
$vendedor = mysqli_fetch_assoc($resVendedor);

// logica de  POST (guardar o borrar una reseña)
$erroresResena = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  //  guardar reseña (Solo usuarios logueados)
  if (isset($_POST['crear_resena'])) {
    if (isset($_SESSION['login']) && $_SESSION['login']) {
      $nombreU = mysqli_real_escape_string($db, $_POST['usuario']);
      $coment = mysqli_real_escape_string($db, $_POST['comentario']);
      $calif = $_POST['calificacion'];

      //  obteners el ID del cliente para ligar su foto
      $clienteId = $_SESSION['id'] ?? 'NULL';

      if (!$coment) $erroresResena[] = "El comentario es obligatorio";

      if (empty($erroresResena)) {
        // guardamos tambin el cliente_id
        $queryInsert = "INSERT INTO resenas (vendedor_id, usuario_nombre, comentario, calificacion, cliente_id) VALUES ('$vendedorId', '$nombreU', '$coment', '$calif', $clienteId)";

        if (mysqli_query($db, $queryInsert)) {
          header("Location: anuncio.php?id=" . $id);
          exit;
        }
      }
    }
  }

  //eliminar reseña (Solo Admin)
  if (isset($_POST['eliminar_resena'])) {
    if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin') {
      $idResena = filter_var($_POST['id_resena'], FILTER_VALIDATE_INT);

      if ($idResena) {
        $queryDelete = "DELETE FROM resenas WHERE id = {$idResena}";
        mysqli_query($db, $queryDelete);
        header("Location: anuncio.php?id=" . $id); // Recargar
        exit;
      }
    }
  }
}

// obtener reseñas (con la foto del usuario)
// Usamos LEFT JOIN para traer la imagen de la tabla 'clientes' si existe
$queryResenas = "SELECT resenas.*, clientes.imagen 
                 FROM resenas 
                 LEFT JOIN clientes ON resenas.cliente_id = clientes.id 
                 WHERE vendedor_id = {$vendedorId} 
                 ORDER BY resenas.id DESC LIMIT 10";
$resResenas = mysqli_query($db, $queryResenas);

include './includes/templates/header.php';
?>

<section class="contenedor seccion">
  <div class="anuncio-info">
    <h1><?php echo $propiedad['titulo']; ?></h1>
    <p class="precio"> Precio: $<?php echo number_format($propiedad['precio'], 2); ?></p>
    <div class="descripcion">
      <p><?php echo nl2br($propiedad['descripcion']); ?></p>
    </div>
  </div>

  <div class="anuncio-fotos">
    <img src="/bienesraices/imagenes/<?php echo $propiedad['imagen']; ?>" alt="Imagen Principal">
    <?php foreach (['imagen1', 'imagen2', 'imagen3'] as $img): ?>
      <?php if ($propiedad[$img]): ?>
        <img src="/bienesraices/imagenes/<?php echo $propiedad[$img]; ?>" alt="">
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</section>

<section class="contenedor seccion seccion-vendedor">

  <h2>Conoce al Vendedor</h2>

  <div class="vendedor-card">
    <div class="vendedor-imagen">
      <?php if (isset($vendedor['imagen']) && $vendedor['imagen']): ?>
        <img src="/bienesraices/imagenes/<?php echo $vendedor['imagen']; ?>" alt="Foto Vendedor">
      <?php else: ?>
        <div class="no-foto">Sin Foto</div>
      <?php endif; ?>
    </div>
    <div class="vendedor-texto">
      <h3><?php echo $vendedor['nombre'] . " " . $vendedor['apellido']; ?></h3>
      <p class="telefono"> Telefono: <?php echo $vendedor['telefono']; ?></p>
      <p class="bio"><?php echo $vendedor['descripcion'] ?? 'Agente certificado de Imperium Bienes Raíces.'; ?></p>
    </div>
  </div>

  <div class="vendedor-extras">

    <div class="columna-resenas">
      <h3>Opiniones de Clientes</h3>

      <?php if (mysqli_num_rows($resResenas) > 0): ?>
        <div class="resenas-lista">
          <?php while ($row = mysqli_fetch_assoc($resResenas)): ?>
            <div class="resena-item">
    <div class="resena-avatar">
        <?php if (isset($row['imagen']) && $row['imagen']): ?>
            <img src="/bienesraices/imagenes/<?php echo $row['imagen']; ?>" alt="Foto Usuario">
        <?php else: ?>
            <div>•</div>
        <?php endif; ?>
    </div>

    <div class="resena-contenido">
        <div>
            <p class="usuario"><?php echo htmlspecialchars($row['usuario_nombre']); ?></p>
            <div class="estrellas">
                <?php for ($i = 0; $i < $row['calificacion']; $i++) echo '★'; ?>
            </div>
        </div>

        <p class="comentario">"<?php echo htmlspecialchars($row['comentario']); ?>"</p>

        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
            <form method="POST" class="form-eliminar" onsubmit="return confirm('¿Borrar?');">
                <input type="hidden" name="id_resena" value="<?php echo $row['id']; ?>">
                <input type="submit" value="Eliminar Spam">
            </form>
        <?php endif; ?>
    </div>
</div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <p class="sin-resenas">Aun no hay reseñas para este vendedor.</p>
      <?php endif; ?>

      <?php if (isset($_SESSION['login']) && $_SESSION['login']): ?>
        <div class="form-resena-box">
          <h4>Deja tu opinión</h4>

          <?php foreach ($erroresResena as $err): ?>
            <p style="color:red; font-weight:bold;"><?php echo $err; ?></p>
          <?php endforeach; ?>

          <form method="POST" class="formulario-resena">
            <input type="hidden" name="crear_resena" value="1">

            <div class="campo">
              <label>Tu Nombre:</label>
              <input type="text" name="usuario" required placeholder="Ej: Xavier Lopez" value="<?php echo $_SESSION['usuario'] ?? ''; ?>">
            </div>

            <div class="campo">
              <label>Calificación:</label>
              <select name="calificacion">
                <option value="5">5 Estrellas</option>
                <option value="4">4 Estrellas</option>
                <option value="3">3 Estrellas</option>
                <option value="2">2 Estrellas</option>
                <option value="1">1 Estrella</option>
              </select>
            </div>

            <div class="campo">
              <label>Comentario:</label>
              <textarea name="comentario" required></textarea>
            </div>

            <div class="botonRegresar3">
              <input type="submit" value="Publicar" class="botonRegresar3">
            </div>
          </form>
        </div>
      <?php else: ?>
        <p class="aviso-login">
          <a href="login.php">Inicia Sesión</a> para dejar una reseña.
        </p>
      <?php endif; ?>
    </div>

    <div class="columna-contacto">
      <h3>Contactar al Vendedor</h3>
      <div class="contacto-card">
        <p>¿Te interesa esta propiedad? Envía un mensaje directo.</p>
        <form class="formulario-contacto-visual" onsubmit="event.preventDefault(); alert('Mensaje enviado');">
          <input type="text" placeholder="Tu Nombre">
          <input type="email" placeholder="Tu Email">
          <textarea placeholder="Me interesa la propiedad: <?php echo $propiedad['titulo']; ?>"></textarea>
          <div class="botonRegresar3" style="margin-top: 0; margin-bottom: 1px;">
            <input type="submit" value="Enviar Mensaje" class="botonRegresar3">
          </div>
        </form>
      </div>
    </div>

  </div>
</section>
<?php incluirTemplates('footer'); ?>

<script src="build/js/bundle.min.js"></script>
</body>

</html>