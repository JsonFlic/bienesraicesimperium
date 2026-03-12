<?php


define('TEMPLATES_URL', __DIR__ . '/templates'); 
define('FUNCIONES_URL', __DIR__ . '/funciones.php');

function incluirTemplates(string $nombre, bool $inicio = false)
{
    // Usamos la constante que ya tiene la ruta completa
    include TEMPLATES_URL . "/{$nombre}.php";
}


function Autenticado(): bool
{


    session_start();
    $auth = $_SESSION['login'];

    if ($auth) {

      return true;
        
    }

    return false;
}


function debugear($variable){

  echo "<pre>";
  var_dump($variable);
  echo "</pre>";
  exit;

}

