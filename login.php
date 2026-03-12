<?php
require 'includes/app.php';
$db = conectarBD();

$errores = [];

//Autenticar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = mysqli_real_escape_string($db, filter_var($_POST['email'], FILTER_VALIDATE_EMAIL));
    $password = mysqli_real_escape_string($db, $_POST['password']);

    if (!$email) {
        $errores[] = "Email No Valido";
    }
    if (!$password) {
        $errores[] = "Password No Valido";
    }

    if (empty($errores)) {

        
        $query = "SELECT * FROM usuarios WHERE email = '{$email}'";
        $resultado = mysqli_query($db, $query);

        if ($resultado->num_rows) {  //pregunta al objeto de la base de datos si el email y contraseña son correctos
    
            $usuario = mysqli_fetch_assoc($resultado);
            
            $auth = password_verify($password, $usuario['password']);

            if ($auth) {  //autenticacion de administrador
                session_start();
                $_SESSION['usuario'] = $usuario['email'];
                $_SESSION['login'] = true;
                $_SESSION['rol'] = 'admin';   //se guarda el rol
                $_SESSION['id'] = $usuario['id']; 

                header('Location: /bienesraices/admin/index.php');
            } else {
                $errores[] = "La contraseña es incorrecta";
            }

        } else {
          
                   //lo mismo pero para vendedores
            $query = "SELECT * FROM vendedores WHERE email = '{$email}'";
            $resultado = mysqli_query($db, $query);

            if ($resultado->num_rows) {
             
                $usuario = mysqli_fetch_assoc($resultado);

                $auth = password_verify($password, $usuario['password']);

                if ($auth) {
                    session_start();
                    $_SESSION['usuario'] = $usuario['email'];
                    $_SESSION['login'] = true;
                    $_SESSION['rol'] = 'vendedor';   
                    $_SESSION['id'] = $usuario['id']; // guardamos el ID del vendedor para mostrarle solamente sus propiedades en el panel

                    header('Location: /bienesraices/admin/index.php'); // Van al mismo panel que el admin
                } else {
                    $errores[] = "La contraseña es incorrecta";
                }

            } else {
                
                   //lo mismo pero para clientes
                $query = "SELECT * FROM clientes WHERE email = '{$email}'";
                $resultado = mysqli_query($db, $query);

                if ($resultado->num_rows) {
                
                    $usuario = mysqli_fetch_assoc($resultado);

                    $auth = password_verify($password, $usuario['password']);

                    if ($auth) {
                        session_start();
                        $_SESSION['usuario'] = $usuario['email'];
                        $_SESSION['login'] = true;
                        $_SESSION['rol'] = 'cliente';
                        $_SESSION['id'] = $usuario['id']; // ID para la foto de perfil

                        header('Location: /bienesraices/index.php'); 
                    } else {
                        $errores[] = "La contraseña es incorrecta";
                    }
                } else {
                    // No existe en ninguna tabla
                    $errores[] = "El usuario no existe";
                }
            }
        }
    }
}

incluirTemplates('header');
?>

<main class="contenedor seccion">
    <h1>INICIAR SESION</h1>

    <?php foreach ($errores as $error):  ?>
        <div class="mensaje error">
            <?php echo $error; ?>
        </div>
    <?php endforeach;  ?>

    <form method="POST" class="formulario">
        <fieldset>
            <legend>Ingrese su Correo Electronico y su Contraseña</legend>

            <label for="email">E-mail</label>
            <input type="email" name="email" placeholder="Email" id="email" required>

            <label for="password">Contraseña</label>
            <input type="password" name="password" placeholder="Contraseña" id="password" required>

            <div class="botonRegresar3">
                <input type="submit" value="Iniciar Sesion" class="botonRegresar3">
            </div>
        </fieldset>
    </form>

    <div style="display:flex; justify-content: space-between; margin-top: 2rem;">
        <div class="botonRegresar3" style="margin-top:0;">
            <a href="/bienesraices/registro.php">Crear cuenta Cliente</a>
        </div>
        
        <div class="botonRegresar3" style="margin-top:0;">
             <a href="/bienesraices/registro_agente.php" style="background-color: #333;">¿Eres Agente? Regístrate</a>
        </div>
    </div>
</main>

<?php
incluirTemplates('footer');
?>