<?php
include_once(dirname(__FILE__) . "/cabecera.php");

// controlador
$barraUbi = [
    [
        "TEXTO" => "Inicio",
        "LINK"  => ""
    ]
];


// Contador visitas
$contador = $_COOKIE["contador"] ?? 0;
$contador++;
setcookie("contador", $contador, time() + 365 * 24 * 60 * 60);


// dibuja la plantilla
inicioCabecera("Relación 8: Sesiones, seguridad");
cabecera();
finCabecera();

inicioCuerpo("Relación 8: Sesiones, seguridad", $barraUbi);
cuerpo($contador, $acceso);
finCuerpo();


// **********************************
// vista

function cabecera()
{
}

function cuerpo($contador, $acceso)
{
?>
    <h1>Página principal</h1>
    <p>Número de visitas: <?= $contador ?></p>
    <br>

    <?php if (!$acceso->hayUsuario()) { ?>
        <a href="/aplicacion/acceso/login.php">Acceso a login</a>
    <?php } else { ?>
        <a href="/aplicacion/usuarios/index.php">Acceso a usuarios</a>
        <br>
        <a href="/aplicacion/personalizar/index.php">Acceso a personalizar</a>

        <?php if ($acceso->puedePermiso(1)) { ?>
            <br>
            <a href="/aplicacion/personalizar/personalizar.php">Configurar colores</a>
        <?php } ?>
    <?php } ?>
<?php
}
