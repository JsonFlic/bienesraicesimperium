<?php 


function conectarBD() : mysqli{
    $db = new mysqli('localhost', 'root', '', 'bienesraices_crud');

    if(!$db){
        echo "Conexion Fallida";
        exit;
    }
    return $db;

   
}