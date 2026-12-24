<?php
session_start();

// só entra quem fez login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$pagina = file_get_contents('../html/quemsomos.html');
$pagina = str_replace("#usuario", htmlspecialchars($_SESSION['nome']), $pagina);

echo $pagina;