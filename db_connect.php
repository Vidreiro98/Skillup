<?php
// Mostrar erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root"; // substitua pelo seu utilizador
$password = ""; // substitua pela sua password
$dbname = "if0_39254804_napratica"; // substitua pelo nome da sua base de dados

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro de ligação: " . $conn->connect_error);
}

// ️ Corrigido: Define o conjunto de caracteres da conexão para UTF-8.
// Isso garante que os dados enviados e recebidos da base de dados utilizem a codificação correta para acentos.
$conn->set_charset("utf8mb4");

?>