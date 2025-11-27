<?php
session_start();

// Verifica token
if (!isset($_SESSION["tiny_access_token"])) {
    die("Token não encontrado. Volte para a tela de integração.");
}

$token = $_SESSION["tiny_access_token"];

$token = $_SESSION['access_token'];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.tiny.com.br/api/v2/product");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $token",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
curl_close($ch);

echo "<pre>";
var_dump($info);
var_dump($response);
echo "</pre>";

$data = json_decode($response, true);

// Função para chamar a API Tiny
function tiny_request($endpoint, $token, $pagina = 1) {
    $url = "https://api.tiny.com.br" . $endpoint . "?pagina=" . $pagina;

    $headers = [
        "Authorization: Bearer " . $token,
        "Accept: application/json"
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

// Buscar produtos
$pagina = 1;
$produtos = [];
$total_paginas = 1;

do {
    $resp = tiny_request("/api/produtos", $token, $pagina);

    if (isset($resp["items"])) {
        $produtos = array_merge($produtos, $resp["items"]);
    }

    if (isset($resp["total_paginas"])) {
        $total_paginas = $resp["total_paginas"];
    }

    $pagina++;

} while ($pagina <= $total_paginas);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - Tiny API 3.0</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th {
            background: #f2f2f2;
            padding: 10px;
        }
        td {
            padding: 8px;
        }
    </style>
</head>
<body>

<h2>Lista de Produtos</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Código</th>
        <th>Preço</th>
        <th>Estoque</th>
    </tr>

    <?php if (!empty($produtos)): ?>
        <?php foreach ($produtos as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p["id"] ?? "", ENT_QUOTES) ?></td>
                <td><?= htmlspecialchars($p["nome"] ?? "", ENT_QUOTES) ?></td>
                <td><?= htmlspecialchars($p["codigo"] ?? "", ENT_QUOTES) ?></td>
                <td><?= htmlspecialchars($p["preco"] ?? "", ENT_QUOTES) ?></td>
                <td><?= htmlspecialchars($p["estoque"] ?? "", ENT_QUOTES) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="5">Nenhum produto encontrado.</td></tr>
    <?php endif; ?>

</table>

</body>
</html>
