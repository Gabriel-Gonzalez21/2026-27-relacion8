<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

// Solo usuarios validados
if (!$acceso->hayUsuario()) {
    paginaError("Debe iniciar sesión para acceder a esta página");
    exit;
}

$barraUbi = [
    [
        "TEXTO" => "Inicio",
        "LINK" => "/index.php"
    ],
    [
        "TEXTO" => "paginaPersonalizada",
        "LINK" => ""
    ]
];

// Color texto
$colorTexto = $_COOKIE["colorTexto"] ?? "black";

// Color fondo
$colorFondo = $_COOKIE["colorFondo"] ?? "white";

// Contador
$contador = $_COOKIE["contador"] ?? 0;
$contador++;
setcookie("contador", $contador, time() + 365 * 24 * 60 * 60);

// Dibuja la plantilla
inicioCabecera("Relación 9: BD");
cabecera($colorTexto, $colorFondo);
finCabecera();

inicioCuerpo("Relación 9: BD", $barraUbi);
cuerpo($contador);
finCuerpo();

// *********************************
// Vista

function cabecera($colorTexto, $colorFondo)
{
?>
    <style>
        #documento {
            color: <?= $colorTexto ?>;
            background-color: <?= $colorFondo ?>;
        }
    </style>
<?php
}

function cuerpo($contador)
{
?>
    <h1>Página personalizada</h1>
    <p>Número de visitas: <?= $contador ?></p>
    <br>
    <a href="personalizar.php">Configurar colores</a>
<?php
}
