<?php
session_start();

// só entra quem fez login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include('config.php');

// receber o cpf pela URL
$cpf = $_GET['cpf'] ?? "";

// carregar os clientes do arquivo
$clientes = [];

if (file_exists($nomeArq)) {
    $clientes = json_decode(file_get_contents($nomeArq), true);
}

if (!is_array($clientes) || $cpf == "" || !isset($clientes[$cpf])) {
    header('Location: clientes.php?msg=naoencontrado');
    exit;
}

$mensagem = "";
$classe = "";

if (isset($_POST['bGravar'])) {

    // receber os dados do formulário
    $nome = trim($_POST['nome'] ?? "");
    $empresa = trim($_POST['empresa'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $telefone = str_replace(["(", ")", "-", " "], "", $_POST['telefone'] ?? "");
    $tipo = trim($_POST['tipo'] ?? "");
    $endereco = trim($_POST['endereco'] ?? "");
    $numero = trim($_POST['numero'] ?? "");
    $bairro = trim($_POST['bairro'] ?? "");
    $cidade = trim($_POST['cidade'] ?? "");
    $estado = trim($_POST['estado'] ?? "");
    $cpf = $_GET['cpf'] ?? "";

    // atualizar os dados do cliente
    $clientes[$cpf] = [
        "nome" => $nome,
        "empresa" => $empresa,
        "email" => $email,
        "telefone" => $telefone,
        "tipo" => $tipo,
        "endereco" => $endereco,
        "numero" => $numero,
        "bairro" => $bairro,
        "cidade" => $cidade,
        "estado" => $estado,
    ];

    // salvar no JSON
    file_put_contents($nomeArq, json_encode($clientes, JSON_PRETTY_PRINT));

    header('Location: clientes.php?msg=atualizado');
    exit;

} else {

    // carregar os dados existentes
    $nome = $clientes[$cpf]['nome'] ?? "";
    $empresa = $clientes[$cpf]['empresa'] ?? "";
    $email = $clientes[$cpf]['email'] ?? "";
    $telefone = $clientes[$cpf]['telefone'] ?? "";
    $tipo = $clientes[$cpf]['tipo'] ?? "";
    $endereco = $clientes[$cpf]['endereco'] ?? "";
    $numero = $clientes[$cpf]['numero'] ?? "";
    $bairro = $clientes[$cpf]['bairro'] ?? "";
    $cidade = $clientes[$cpf]['cidade'] ?? "";
    $estado = $clientes[$cpf]['estado'] ?? "";
}

// exibir o formulário preenchido
$pagina = file_get_contents('../html/cliente.html');

$troca = [
    "#titulo" => "Editar cliente",
    "#rotulo" => "Salvar alterações",
    "#mensagem" => htmlspecialchars($mensagem),
    "#classe" => $classe,
    "#usuario" => htmlspecialchars($_SESSION['nome']),
    "#v_nome" => htmlspecialchars($nome),
    "#v_empresa" => htmlspecialchars($empresa),
    "#v_cpf" => htmlspecialchars($cpf),
    "#v_email" => htmlspecialchars($email),
    "#v_telefone" => htmlspecialchars($telefone),
    "#v_tipo" => htmlspecialchars($tipo),
    "#v_endereco" => htmlspecialchars($endereco),
    "#v_numero" => htmlspecialchars($numero),
    "#v_bairro" => htmlspecialchars($bairro),
    "#v_cidade" => htmlspecialchars($cidade),
    "#v_estado" => htmlspecialchars($estado),
    "#acao" => "editar_cliente.php?cpf=" . urlencode($cpf),
    "#cpf_readonly" => "readonly",
];

echo strtr($pagina, $troca);
