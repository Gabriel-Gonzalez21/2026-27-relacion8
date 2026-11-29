<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

$acceso -> quitarRegistroUsuario();     //Cerrar sesión

header("Location: /index.php");     //Redirigir al Inicio

exit;