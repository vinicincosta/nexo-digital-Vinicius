<?php
session_start();

// só entra quem fez login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include('config.php');

// receber o arquivo de cpf que é obrigatório
$cpf = "";
if (isset($_GET['cpf'])) {
    $cpf = $_GET['cpf'];
}
if ($cpf != "") {
    // carregar os dados dos arquivo
    $dadosJson = file_get_contents($nomeArq);

    // Decodificar Json
    $clientes = json_decode($dadosJson, true);
    if (!is_array($clientes)) {
        $clientes = [];
    }

    // banco auxiliar
    $novoDB = [];
    foreach ($clientes as $cpf_db => $dados) {
        if ((string) $cpf_db === $cpf)
            continue;
        $dadosUso = [];
        $dadosUso["nome"] = $dados["nome"];
        $dadosUso["empresa"] = $dados["empresa"];
        $dadosUso["email"] = $dados["email"];
        $dadosUso["telefone"] = $dados["telefone"];
        $dadosUso["tipo"] = $dados["tipo"];
        $novoDB[$cpf_db] = $dadosUso;

    }
    // Gravar o novo banco de dados sem o cpf excluido
    file_put_contents($nomeArq, json_encode($novoDB, JSON_PRETTY_PRINT));

    // volta para a lista de clientes
    header('location: clientes.php?msg=excluido');
    exit;
}

header('location: clientes.php');