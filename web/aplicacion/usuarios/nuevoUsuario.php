<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/aplicacion/config/acceso_bd.php");

//CONTROLADOR

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Nuevo usuario", "LINK" => ""]
];


if (!$acceso->hayUsuario() || !$acceso->puedePermiso(2) /*|| !$acceso->puedePermiso(3)*/) {
    paginaError("No tiene permisos para acceder");
    exit;
}

$errores = [];

$nick = "";
$nombre = "";
$nif = "";
$direccion = "";
$poblacion = "";
$provincia = "";
$cp = "";
$fecha_nacimiento = "";

if (isset($_POST["guardar"])) {
    $nick = trim($_POST["nick"]);
    $nombre = trim($_POST["nombre"]);
    $nif = trim($_POST["nif"]);
    $direccion = trim($_POST["direccion"]);
    $poblacion = trim($_POST["poblacion"]);
    $provincia = trim($_POST["provincia"]);
    $cp = trim($_POST["cp"]);
    $fecha_nacimiento = trim($_POST["fecha_nacimiento"]);

    //VALIDACIONES
    if ($nick == "") {
        $errores["nick"] = "Debe indicar un nick";
    }

    if ($nombre == "") {
        $errores["nombre"] = "Debe indicar un nombre";
    }

    if ($cp != "" && mb_strlen($cp) != 5) {
        $errores["cp"] = "CP incorrecto";
    }

    $conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);

    //Verificar si el nick es repetido
    $sql = "SELECT * FROM usuarios WHERE nick='$nick'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $errores["nick"] = "Ese nick ya existe";
    }

    //INSERT
    if (count($errores) == 0) {
        $sql = "INSERT INTO usuarios (nick, nombre, nif, direccion, poblacion, provincia, cp, fecha_nacimiento) 
                VALUES ('$nick', '$nombre', '$nif', '$direccion', '$poblacion', '$provincia', '$cp', '$fecha_nacimiento')";

        $conexion->query($sql);
        $id = $conexion->insert_id;

        header("Location: verUsuario.php?cod=" . $id);
        exit;
    }
}

//PLANTILLA

inicioCabecera("Nuevo usuario");
cabecera();
finCabecera();

inicioCuerpo("Nuevo usuario", $barraUbi);
cuerpo($errores, $nick, $nombre, $nif, $direccion, $poblacion, $provincia, $cp, $fecha_nacimiento);
finCuerpo();

//**********************************************************

function cabecera()
{
}

function cuerpo(
    array $errores,
    string $nick,
    string $nombre,
    string $nif,
    string $direccion,
    string $poblacion,
    string $provincia,
    string $cp,
    string $fecha_nacimiento
) {
?>
    <h1>Nuevo usuario</h1>

    <form action="" method="post">
        Nick:
        <input type="text" name="nick" value="<?= $nick ?>">
        <br>
        <?= $errores["nick"] ?? "" ?>
        <br><br>

        Nombre:
        <input type="text" name="nombre" value="<?= $nombre ?>">
        <br>
        <?= $errores["nombre"] ?? "" ?>
        <br><br>

        NIF:
        <input type="text" name="nif" value="<?= $nif ?>">
        <br><br>

        Dirección:
        <input type="text" name="direccion" value="<?= $direccion ?>">
        <br><br>

        Población:
        <input type="text" name="poblacion" value="<?= $poblacion ?>">
        <br><br>

        Provincia:
        <input type="text" name="provincia" value="<?= $provincia ?>">
        <br><br>

        CP:
        <input type="text" name="cp" value="<?= $cp ?>">
        <br>
        <?= $errores["cp"] ?? "" ?>
        <br><br>

        Fecha nacimiento:
        <input type="date" name="fecha_nacimiento" value="<?= $fecha_nacimiento ?>">
        <br><br>

        <button type="submit" name="guardar">Guardar</button>
    </form>

    <br>

    <a href="index.php">Cancelar</a>
<?php
}
