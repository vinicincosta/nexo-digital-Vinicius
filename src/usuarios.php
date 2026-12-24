<?php

session_start();
include('config.php');

$tabela = "";


// confirmar se o arquivo existe
if (!file_exists($arqUsuarios)) {

    $tabela = "<h2>Sem dados para mostrar</h2>";

} else {

    // carregar os dados do arquivo
    $dadosJson = file_get_contents($arqUsuarios);

    // decodificar o JSON
    $usuarios = json_decode($dadosJson, true);

    if (empty($usuarios)) {

        $tabela = "<tr><td colspan='3'>Nenhum usuário cadastrado.</td></tr>";

    } else {

        // fazer um loop para mostrar os usuários
        foreach ($usuarios as $email => $dados) {

            $tabela .= "<tr>";

            $tabela .= "<td>";
            $tabela .= $dados['nome'] ?? $email;
            $tabela .= "</td>";

            $tabela .= "<td>";
            $tabela .= $email;
            $tabela .= "</td>";

            $tabela .= "<td class='acoes'>";

            $tabela .= "<td class='acoes'>";
            $tabela .= "<a class='btn-tabela' href='editar_usuario.php?email=$email'>Editar</a>";
            $tabela .= "<a class='btn-tabela perigo' href='excluir_usuario.php?email=$email'>Excluir</a>";
            $tabela .= "</td>";

            $tabela .= "</tr>";
        }
    }
}

// carregar a página HTML
$pagina = file_get_contents('../html/usuarios.html');

// inserir a tabela no HTML
$pagina = str_replace("#tabela", $tabela, $pagina);

// substituir o usuário do menu
$pagina = str_replace("#usuario", $_SESSION['usuario'] ?? "", $pagina);

// exibir a página
echo $pagina;

?>