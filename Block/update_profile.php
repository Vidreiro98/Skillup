<?php
require_once __DIR__ . '/../db_connect.php';
session_start();

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validação básica
    if (!isset($_SESSION['tipo'])) {
        header("Location: registar.php");
        exit();
    }

    // Sanitiza inputs
    $nome = trim($_POST['nome']);
    $telefone = trim($_POST['telefone']);
    $data_nascimento = $_POST['data_nascimento'];
    $img = trim($_POST['img']);

    if ($_SESSION['tipo'] === 'utilizador') {
        $user_id = $_SESSION['user_id'];
        $aceite_newsletter = isset($_POST['aceite_newsletter']) ? 1 : 0;

        $sql = "UPDATE utilizadores SET 
                nome = ?, telefone = ?, data_nascimento = ?, aceite_newsletter = ?
                WHERE utilizador_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssii", $nome, $telefone, $data_nascimento, $aceite_newsletter, $user_id);
        $stmt->execute();

    } elseif ($_SESSION['tipo'] === 'gestor') {
        $gestor_id = $_SESSION['gestor_id'];

        $sql = "UPDATE gestor SET 
                nome = ?, telefone = ?, data_nascimento = ?, foto_perfil = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nome, $telefone, $data_nascimento, $img, $gestor_id);
        $stmt->execute();
    }

    if ($stmt->affected_rows >= 0) {
        // Redireciona de volta para o perfil
        header("Location: /NaPratica/profile.php");
        exit();
    } else {
        echo "Erro ao atualizar perfil.";
    }

    $stmt->close();
} else {
    header("Location: profile.php");
    exit();
}
?>
