<?php
session_start();

// só entra quem fez login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include('config.php');

// capturar os dados que vêm do POST
$nome = trim($_POST['nome'] ?? "");
$email = trim($_POST['email'] ?? "");
$senha = trim($_POST['senha'] ?? "");

// verifico se o formulário foi enviado
if (isset($_POST['bGravar'])) {

    // verifico se o arquivo existe
    if (file_exists($arqUsuarios)) {
        $conteudo = file_get_contents($arqUsuarios);
        $usuarios = json_decode($conteudo, true);
    } else {
        $usuarios = [];
    }

    if (!is_array($usuarios)) {
        $usuarios = [];
    }

    // criar um array com os dados do usuário
    $novoUsuario = [
        "nome" => $nome,
        "email" => $email,
        "senha" => md5($senha),
    ];

    // adicionar o novo usuário no array
    $usuarios[$email] = $novoUsuario;

    // transformar o array em JSON
    $jsonData = json_encode($usuarios, JSON_PRETTY_PRINT);

    // salvar no disco
    file_put_contents($arqUsuarios, $jsonData);

    // volta para a lista de usuários
    header('Location: usuarios.php?msg=cadastrado');
    exit;
}

// exibir o formulário
$pagina = file_get_contents('../html/usuario.html');

$troca = [
    "#titulo" => "Novo usuário",
    "#rotulo" => "Cadastrar usuário",
    "#acao" => "cadastro_usuario.php",
    "#mensagem" => "",
    "#classe" => "",
    "#usuario" => htmlspecialchars($_SESSION['nome']),
    "#v_nome" => htmlspecialchars($nome),
    "#v_email" => htmlspecialchars($email),
    "#email_readonly" => "",
];

echo strtr($pagina, $troca);

?>