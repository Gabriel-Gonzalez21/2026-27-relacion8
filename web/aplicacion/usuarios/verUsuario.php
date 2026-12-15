<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/aplicacion/config/acceso_bd.php");

// CONTROLADOR

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Ver usuarios", "LINK" => ""]
];


if (!$acceso->hayUsuario() || !$acceso->puedePermiso(2)) {
    paginaError("No tiene permisos para acceder");
    exit;
}

//Recoger el código recibido
$cod = $_GET["cod"] ?? 0;

//Conexión
$conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);

//Buscar usuario
$sql = "SELECT * FROM usuarios WHERE cod_usuario = $cod";
$resultado = $conexion->query($sql);

//Comprobar que existe
if ($resultado->num_rows == 0) {
    paginaError("Usuario no encontrado");
    exit;
}

//Recuperar datos
$usuario = $resultado->fetch_assoc();


// PLANTILLA
inicioCabecera("Ver usuario");
cabecera();
finCabecera();

inicioCuerpo("Ver usuario", $barraUbi);
cuerpo($usuario, $acceso);
finCuerpo();

//**********************************************************

function cabecera()
{
}

function cuerpo(array $usuario, $acceso)
{
?>
    <h1>Ver usuario</h1>

    <form>
        Nick:
        <input type="text" readonly value="<?= $usuario["nick"] ?>">
        <br><br>

        Nombre:
        <input type="text" readonly value="<?= $usuario["nombre"] ?>">
        <br><br>

        NIF:
        <input type="text" readonly value="<?= $usuario["nif"] ?>">
        <br><br>

        Dirección:
        <input type="text" readonly value="<?= $usuario["direccion"] ?>">
        <br><br>

        Población:
        <input type="text" readonly value="<?= $usuario["poblacion"] ?>">
        <br><br>

        Provincia:
        <input type="text" readonly value="<?= $usuario["provincia"] ?>">
        <br><br>

        CP:
        <input type="text" readonly value="<?= $usuario["cp"] ?>">
        <br><br>

        Fecha nacimiento:
        <input type="text" readonly value="<?= $usuario["fecha_nacimiento"] ?>">
        <br><br>

        Borrado:
        <input type="text" readonly value="<?= $usuario["borrado"] ?>">
    </form>

    <br>

    <a href="index.php">Volver al listado</a>

    <?php if ($acceso->puedePermiso(3)) { ?>
        | <a href="modificarUsuario.php?cod=<?= $usuario["cod_usuario"] ?>">Modificar</a>
        | <a href="borrarUsuario.php?cod=<?= $usuario["cod_usuario"] ?>">Borrar</a>
    <?php } ?>
<?php
}
