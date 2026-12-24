<?php
session_start();

// só entra quem fez login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include('config.php');

// receber o email pela URL
$email = $_GET['email'] ?? "";

// carregar os usuários do arquivo
$usuarios = [];

if (file_exists($arqUsuarios)) {
    $usuarios = json_decode(file_get_contents($arqUsuarios), true);
}

if (!is_array($usuarios) || !isset($usuarios[$email])) {
    header('Location: usuarios.php?msg=naoencontrado');
    exit;
}

// carregar os dados atuais
$nome = $usuarios[$email]['nome'] ?? "";

$mensagem = "";
$classe = "";

if (isset($_POST['bGravar'])) {

    // receber os dados do formulário
    $nome = trim($_POST['nome'] ?? "");
    $senha = trim($_POST['senha'] ?? "");

    // atualizar o nome
    $usuarios[$email]['nome'] = $nome;

    // atualizar a senha somente se foi preenchida
    if ($senha != "") {
        $usuarios[$email]['senha'] = md5($senha);
    }

    // salvar os dados no JSON
    file_put_contents($arqUsuarios, json_encode($usuarios, JSON_PRETTY_PRINT));

    header('Location: usuarios.php?msg=atualizado');
    exit;
}

// carregar a página HTML
$pagina = file_get_contents('../html/usuario.html');

// substituir os marcadores
$troca = [
    "#titulo" => "Editar usuário",
    "#rotulo" => "Salvar alterações",
    "#acao" => "editar_usuario.php?email=" . urlencode($email),
    "#mensagem" => htmlspecialchars($mensagem),
    "#classe" => $classe,
    "#usuario" => htmlspecialchars($_SESSION['nome']),
    "#v_nome" => htmlspecialchars($nome),
    "#v_email" => htmlspecialchars($email),
    "#email_readonly" => "readonly",
];

// exibir formulário
echo strtr($pagina, $troca);

?>