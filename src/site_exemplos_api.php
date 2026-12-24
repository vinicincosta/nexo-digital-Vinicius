<?php
session_start();

// só entra quem fez login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$dados = null;
$erro = "";
$tabela = "";
$total = 0;

// Chama a API e transforma o JSON em array
$resposta = file_get_contents("https://jsonplaceholder.typicode.com/users");
$dados = json_decode($resposta, true);

// API fora do ar ou resposta vazia
if ($dados == null) {
    $erro = "Não foi possível buscar os sites de exemplo.";
} else {

    // percorrer os dados retornados pela API
    foreach ($dados as $site) {

        $tabela .= "<tr>";
        $tabela .= "<td>" . htmlspecialchars($site['website']) . "</td>";
        $tabela .= "<td>" . htmlspecialchars($site['company']['name']) . "</td>";
        $tabela .= "<td>" . htmlspecialchars($site['name']) . "</td>";
        $tabela .= "<td>" . htmlspecialchars($site['address']['city']) . "</td>";
        $tabela .= "</tr>";

        $total++;
    }
}

// se não houver dados
if ($dados == null) {
    $tabela = "<tr><td colspan='4'>Não foi possível carregar os sites de exemplo.</td></tr>";
}

// carregar a página HTML
$pagina = file_get_contents('../html/exemplos.html');

// substituir os marcadores
echo strtr($pagina, [
    "#usuario" => htmlspecialchars($_SESSION['usuario']),
    "#mensagem" => $erro,
    "#classe" => ($erro != "") ? "erro" : "",
    "#total" => $total . " sites de exemplo",
    "#linhas" => $tabela
]);

?>