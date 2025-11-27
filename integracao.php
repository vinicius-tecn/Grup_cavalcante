<?php
file_put_contents("debug_tiny.log",
    date("Y-m-d H:i:s") . " | " . $_SERVER['REQUEST_URI'] . "\n",
    FILE_APPEND
);
?>
<?php
// integraçao.php - estrutura básica HTML em PHP
$title = 'Página Inicial';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>
</head>
<body>
<?php
session_start();

if (!isset($_GET['code'])) {
    die("Code não recebido.");
}

$code = $_GET['code'];

$client_id = "tiny-api-38a60a1b0b0aaf9d1a7ab2249aa050172e0828ff-1763469096";
$client_secret = "SMApeypxl29HxZelyiisamVPfHZGcpbQ";
$redirect_uri = "https://grupocavalcante.net.br/integracao.php";

// URL correta para obter o token
$token_url = "https://accounts.tiny.com.br/realms/tiny/protocol/openid-connect/token";

$data = [
    "grant_type" => "authorization_code",
    "code" => $code,
    "redirect_uri" => $redirect_uri,
    "client_id" => $client_id,
    "client_secret" => $client_secret
];

$ch = curl_init($token_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$token = json_decode($response, true);

if (!isset($token["access_token"])) {
    echo "<b>Erro ao obter token:</b><br><br>";
    var_dump($token);
    exit;
}

$_SESSION["tiny_access_token"] = $token["access_token"];

echo "Token salvo na sessão com sucesso!<br><br>";
echo '<a href="produtos.php">Listar produtos</a>';
?>
</body>
</html>