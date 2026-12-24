<?php
session_start();

// só entra quem fez login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// carregar a página inicial
$pagina = file_get_contents('../html/inicio.html');

// substituir o nome do usuário
$troca = [
    "#usuario" => htmlspecialchars($_SESSION['nome']),
];

echo strtr($pagina, $troca);