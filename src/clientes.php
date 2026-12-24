<?php

include('config.php');

$tabela = "";

// confirmar se o arquivo existe
if (!file_exists($nomeArq)) {

    $tabela = "<h2>Sem dados para mostrar</h2>";

} else {

    // carregar os dados do arquivo
    $dadosJson = file_get_contents($nomeArq);

    // decodificar o JSON
    $clientes = json_decode($dadosJson, true);

    if (empty($clientes)) {

        $tabela = "<tr><td colspan='7'>Nenhum cliente cadastrado.</td></tr>";

    } else {

        // fazer um loop para mostrar os clientes
        foreach ($clientes as $cpf => $dados) {

            $tabela .= "<tr>";

            $tabela .= "<td>";
            $tabela .= $cpf;
            $tabela .= "</td>";

            $tabela .= "<td>";
            $tabela .= $dados['nome'];
            $tabela .= "</td>";

            $tabela .= "<td>";
            $tabela .= $dados['empresa'];
            $tabela .= "</td>";

            $tabela .= "<td>";
            $tabela .= $dados['email'];
            $tabela .= "</td>";

            $tabela .= "<td>";
            $tabela .= $dados['telefone'];
            $tabela .= "</td>";

            $tabela .= "<td>";
            $tabela .= $tiposSite[$dados['tipo']] ?? $dados['tipo'] ?? "";
            $tabela .= "</td>";

            $tabela .= "<td class='acoes'>";
            $tabela .= "<a class='btn-tabela' href='editar_cliente.php?cpf=" . urlencode($cpf) . "'>Editar</a>";
            $tabela .= "<a class='btn-tabela perigo' href='excluir_cliente.php?cpf=$cpf'>Excluir</a>";

            $tabela .= "</td>";

            $tabela .= "</tr>";
        }
    }
}

// carregar a página HTML
$pagina = file_get_contents('../html/clientes.html');

// inserir a tabela no HTML
$pagina = str_replace("#tabela", $tabela, $pagina);

// exibir a página
echo $pagina;

?>