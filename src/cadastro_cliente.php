<?php
session_start();

// só entra quem fez login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include('config.php');

// capturar os dados que vem do POST
$nome = trim($_POST['nome'] ?? "");
$empresa = trim($_POST['empresa'] ?? "");
$cpf = $_POST['cpf'] ?? "";
$email = trim($_POST['email'] ?? "");
$telefone = $_POST['telefone'] ?? "";
$tipo = trim($_POST['tipo'] ?? "");
$endereco = trim($_POST['endereco'] ?? "");
$numero = trim($_POST['numero'] ?? "");
$bairro = trim($_POST['bairro'] ?? "");
$cidade = trim($_POST['cidade'] ?? "");
$estado = trim($_POST['estado'] ?? "");

// deixa só os números do CPF e do telefone
$cpf = str_replace([".", "-", " "], "", $cpf);
$telefone = str_replace(["(", ")", "-", " "], "", $telefone);

$mensagem = "";
$classe = "";

// verifico se o formulário foi enviado (botão Gravar)
if (isset($_POST['bGravar'])) {

    // verifico se o arquivo existe
    if (file_exists($nomeArq)) {
        $conteudo = file_get_contents($nomeArq);
        $clientes = json_decode($conteudo, true);
    } else {
        $clientes = [];
    }

    if (!is_array($clientes)) {
        $clientes = [];
    }

    // criar um array com os dados do cliente
    $novoCliente = [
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

    // adicionar o novo cliente no array
    $clientes[$cpf] = $novoCliente;

    // transformar o array em JSON
    $jsonData = json_encode($clientes, JSON_PRETTY_PRINT);

    // salvar no disco
    file_put_contents($nomeArq, $jsonData);

    // volta para a lista de clientes
    header('Location: clientes.php?msg=cadastrado');
    exit;
}

// Exibir o formulário
$pagina = file_get_contents('../html/cliente.html');

$troca = [
    "#titulo" => "Novo cliente",
    "#rotulo" => "Cadastrar cliente",
    "#acao" => "cadastro_cliente.php",
    "#mensagem" => htmlspecialchars($mensagem),
    "#classe" => $classe,
    "#cpf_readonly" => "",
    "#ativo_clientes" => "",
    "#ativo_cadastro" => "ativo",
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
];

echo strtr($pagina, $troca);
