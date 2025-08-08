<?php
ini_set('display_errors', 1);
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'config.php';
session_start();

// Verifica se veio o code
if (!isset($_GET['code'])) {
    die('Código de autorização não fornecido.');
}

// Troca o code pelo token
$token_request = [
    'code' => $_GET['code'],
    'client_id' => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri' => GOOGLE_REDIRECT_URI,
    'grant_type' => 'authorization_code'
];

$ch = curl_init('https://oauth2.googleapis.com/token');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_request));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$access_token = $data['access_token'] ?? null;

if (!$access_token) {
    die('Erro ao obter o token de acesso.');
}

// Busca os dados do usuário
$ch = curl_init('https://www.googleapis.com/oauth2/v2/userinfo');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $access_token]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$userinfo = json_decode(curl_exec($ch), true);
curl_close($ch);

// Armazena na sessão
$_SESSION['user'] = $userinfo;

// Redireciona para a página do usuário
header('Location: user.php');
exit;
