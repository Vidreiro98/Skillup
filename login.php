<?php
require_once 'db_connect.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $erro = "";

    // Validação básica
    if (empty($email) || empty($password)) {
        $erro = "Preencha todos os campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido.";
    } elseif (strlen($password) <= 6) {
        $erro = "Password demasiado curta.";
    } else {
        // Procurar utilizador na tabela "utilizadores"
        $stmt = $conn->prepare("SELECT * FROM utilizadores WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user) {
            // Verificar password
            if (password_verify($password, $user['password'])) {
                // Guardar dados na sessão
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nome'] = $user['nome'];
                $_SESSION['tipo'] = $user['tipo'];

                // Redirecionar conforme tipo
                if (in_array($user['tipo'], ['owner', 'admin', 'mod'])) {
                    header("Location: dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                $erro = "Email ou password incorretos.";
            }
        } else {
            $erro = "Email ou password incorretos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Login de Utilizador</title>
</head>
<body>
    <?php include('block/header.php'); ?>

    <?php if (!empty($erro)): ?>
        <div style="color: red;"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <h2>Login utilizador</h2>
    <form method="POST" action="login.php">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>
        <input type="submit" value="Login">
    </form>

    <h2><a href="registar.php">Registar</a></h2>
    <a href="recuperar_password.php">Recuperar password</a>
</body>
</html>
