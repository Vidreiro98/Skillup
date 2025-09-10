<?php
session_start();
require_once 'db_connect.php';

// Verificar sessão
if (!isset($_SESSION['tipo']) || !isset($_SESSION['user_id'])) {
    die('Sessão inválida!');
}

// Obter ID do utilizador atual
$user_id = $_SESSION['user_id'];

// Buscar dados do utilizador na base de dados
$sql = "SELECT id, nome, email, telefone, data_stamp, data_nascimento, aceite_newsletter, tipo
        FROM utilizadores
        WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// Se não encontrar utilizador
if (!$row) {
    die('Utilizador não encontrado.');
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil com PHP</title>
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>
    <?php include'block/header.php' ?>

    <a href="block/logout.php">logout</a>
    <div class="form-container">
        <h2>Editar Perfil</h2> 
        <form method="POST" action="block/update_profile.php">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($row['nome']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email (Não Editável)</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" disabled>
            </div>
            <div class="form-group">
                <a type="password" id="password" name="password" href="password_change.php">Alterar password</a>
            </div>
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="tel" id="telefone" name="telefone" value="<?php echo htmlspecialchars($row['telefone']); ?>">
            </div>
            <div class="form-group">
                <label for="data_nascimento">Data de Nascimento</label>
                <input type="date" id="data_nascimento" name="data_nascimento" value="<?php echo htmlspecialchars($row['data_nascimento']); ?>">
            </div>
            <?php if ($_SESSION['tipo'] === 'utilizador'){ ?>
            <div class="checkbox-group">
                <input type="checkbox" id="aceite_newsletter" name="aceite_newsletter" <?php echo $row['aceite_newsletter'] ? 'checked' : ''; ?>>
                <label for="aceite_newsletter">Aceitar Newsletter</label>
            </div>
            <?php } ?>
            <button type="submit">Guardar Alterações</button>
        </form>
    </div>
</body>
</html>
