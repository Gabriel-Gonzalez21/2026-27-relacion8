<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
include_once(RUTABASE . "/aplicacion/config/acceso_bd.php");

// CONTROLADOR

$barraUbi = [
    ["TEXTO" => "Inicio", "LINK" => "/index.php"],
    ["TEXTO" => "Usuarios", "LINK" => "/aplicacion/usuarios/index.php"],
    ["TEXTO" => "Borrar usuario", "LINK" => ""]
];


if (!$acceso->hayUsuario() || !$acceso->puedePermiso(2) || !$acceso->puedePermiso(3)) {
    paginaError("No tiene permisos");
    exit;
}

// Recoger código
$cod = $_GET["cod"] ?? 0;

// Conexión
$conexion = new mysqli($servidor, $usuario, $contraseña, $baseDeDatos);

// Buscar usuario
$sql = "SELECT * FROM usuarios WHERE cod_usuario = $cod";
$resultado = $conexion->query($sql);

if ($resultado->num_rows == 0) {
    paginaError("Usuario no encontrado");
    exit;
}

$usuario = $resultado->fetch_assoc();

// Confirmación
if (isset($_POST["confirmar"])) {
    $codAcl = $acl->getCodUsuario($usuario["nick"]);
    if ($codAcl !== false && !$acl->setBorrado($codAcl, true)) {
        paginaError("No se ha podido actualizar el estado del usuario en la ACL");
        exit;
    }

    $sentencia = $conexion->prepare("UPDATE usuarios SET borrado = 1 WHERE cod_usuario = ?");
    $sentencia->bind_param("i", $cod);
    if (!$sentencia->execute()) {
        paginaError("No se ha podido borrar el usuario");
        exit;
    }

    header("Location: index.php?borrado=0");
    exit;
}

// PLANTILLA

inicioCabecera("Borrar usuario");
cabecera();
finCabecera();

inicioCuerpo("Borrar usuario", $barraUbi);
cuerpo($usuario);
finCuerpo();

// **********************************************************

function cabecera()
{
}

function cuerpo(array $usuario)
{
?>
    <h1>Borrar usuario</h1>

    <p>¿Desea borrar este usuario?</p>

    <form method="post">
        Nick:
        <input type="text" value="<?= $usuario["nick"] ?>" readonly>
        <br><br>

        Nombre:
        <input type="text" value="<?= $usuario["nombre"] ?>" readonly>
        <br><br>

        NIF:
        <input type="text" value="<?= $usuario["nif"] ?>" readonly>
        <br><br>

        <button type="submit" name="confirmar">Confirmar borrado</button>
    </form>

    <br>

    <a href="index.php">Cancelar</a>
    |
    <a href="verUsuario.php?cod=<?= $usuario["cod_usuario"] ?>">Volver al usuario</a>
<?php
}