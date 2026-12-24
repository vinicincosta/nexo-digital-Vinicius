<?php
session_start();

// quem já entrou vai direto para a página inicial
if (isset($_SESSION['usuario'])) {
    header('Location: inicio.php');
    exit;
}

include('config.php');

// capturar os dados que vem do POST
$email = trim($_POST['email'] ?? "");
$senha = trim($_POST['senha'] ?? "");

$mensagem = "";
$classe = "";

// verificar se o formulário foi enviado
if (isset($_POST['bEntrar'])) {

    // carregar os usuários do arquivo
    if (file_exists($arqUsuarios)) {
        $conteudo = file_get_contents($arqUsuarios);
        $usuarios = json_decode($conteudo, true);
    } else {
        $usuarios = [];
    }

    if (!is_array($usuarios)) {
        $usuarios = [];
    }

    // verificar se o usuário existe e se a senha está correta
    if (
        isset($usuarios[$email]) &&
        md5($senha) == $usuarios[$email]['senha']
    ) {
        // criar a sessão do usuário
        $_SESSION['usuario'] = $email;
        $_SESSION['nome'] = $usuarios[$email]['nome'] ?? $email;

        header('Location: inicio.php');
        exit;
    } else {
        $mensagem = "E-mail ou senha incorretos.";
        $classe = "erro";
    }
}

// exibir a página de login
$pageLogin = file_get_contents('../html/login.html');

$pageLogin = strtr($pageLogin, [
    "#mensagem" => htmlspecialchars($mensagem),
    "#classe" => $classe,
    "#v_email" => htmlspecialchars($email),
]);

echo $pageLogin;
