<?php
session_start();

// só entra quem fez login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include('config.php');

// receber o email que é obrigatório
$email = "";
if (isset($_GET['email'])) {
    $email = $_GET['email'];
}

if ($email != "") {

    // carregar os dados do arquivo
    $dadosJson = file_get_contents($arqUsuarios);

    // Decodificar Json
    $usuarios = json_decode($dadosJson, true);

    if (!is_array($usuarios)) {
        $usuarios = [];
    }

    // banco auxiliar
    $novoDB = [];

    foreach ($usuarios as $email_db => $dados) {
        if ((string) $email_db === $email)
            continue;

        $dadosUso = [];
        $dadosUso["email"] = $dados["email"];
        $dadosUso["senha"] = $dados["senha"];

        $novoDB[$email_db] = $dadosUso;
    }

    // Gravar o novo banco de dados sem o email excluído
    file_put_contents($arqUsuarios, json_encode($novoDB, JSON_PRETTY_PRINT));

    // volta para a lista de usuários
    header('location: usuarios.php?msg=excluido');
    exit;
}

header('location: usuarios.php');
