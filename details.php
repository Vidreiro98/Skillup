<?php 
require_once 'db_connect.php';
session_start();
$tipo_usuario = $_SESSION['user_type'] ?? 'null';
$id_evento = $_GET['id_evento'];
$utilizador_id = $_SESSION['user_id'] ?? null; // ID do utilizador logado

if ($id_evento === null) {
    die("ID do evento não fornecido.");
}

$sql_evento = "SELECT 
    id, nome, titulo, cidade, preco, localizacao, 
    vagas, utilizadores_id, detalhes
FROM eventos
WHERE id = ?";
$stmt_evento = $conn->prepare($sql_evento);
$stmt_evento->bind_param("i", $id_evento);
$stmt_evento->execute();
$result_evento = $stmt_evento->get_result();
$evento = $result_evento->fetch_assoc();

if (!$evento) {
    die("Evento não encontrado.");
}

// Obtém o ID do criador/utilizador que publicou o evento
$id_criador_evento = $evento['utilizadores_id'];

// Query para obter o nome do criador do evento (o utilizador com o id_criador_evento)
$sql_nome_criador = "SELECT nome FROM utilizadores WHERE id = ?";
$stmt_nome_criador = $conn->prepare($sql_nome_criador);
$stmt_nome_criador->bind_param("i", $id_criador_evento);
$stmt_nome_criador->execute();
$result_nome_criador = $stmt_nome_criador->get_result();
$criador = $result_nome_criador->fetch_assoc();
$nome_criador = $criador['nome'] ?? 'Desconhecido'; // Nome do criador do evento, com fallback

$sql_imgs = "SELECT img FROM imagens_evento WHERE id_evento = ?";
$stmt_imgs = $conn->prepare($sql_imgs);
$stmt_imgs->bind_param("i", $id_evento);
$stmt_imgs->execute();
$result_imgs = $stmt_imgs->get_result();
$imagens = [];
while ($row = $result_imgs->fetch_assoc()) {
    $imagens[] = $row['img'];
}
$primeira_imagem = $imagens[0] ?? null; // Obtém a primeira imagem para o cabeçalho

$stmt = $conn->prepare("SELECT id FROM agendamentos WHERE id_utilizador = ? AND id_evento = ?");
$stmt->bind_param("ii", $utilizador_id, $id_evento);
$stmt->execute();
$result = $stmt->get_result();
$row_agendamentos = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($evento['titulo']); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/detail_grid.css">
</head>
<body>
   
    <?php  include 'block/header.php' ?> 
    
    <div class="course-page-container">
        <?php if ($primeira_imagem): ?>
            <img src="<?= htmlspecialchars($primeira_imagem) ?>" alt="Imagem do Evento" class="course-header-img">
        <?php endif; ?>

        <div class="course-content">
            <h1><?php echo htmlspecialchars($evento['titulo']); ?></h1>
            <p class="creator-name">Por: <?php echo htmlspecialchars($nome_criador); ?></p>
            
            <div class="course-details">
                <div class="course-details-item">
                    <h4>Preço:</h4>
                    <span><?php echo htmlspecialchars($evento['preco']); ?>€</span>
                </div>
                <div class="course-details-item">
                    <h4>Localização:</h4>
                    <span><?php echo htmlspecialchars($evento['localizacao']); ?></span>
                </div>
                <div class="course-details-item">
                    <h4>Vagas:</h4>
                    <span><?php echo htmlspecialchars($evento['vagas']); ?></span>
                </div>
                <div class="course-details-item">
                    <h4>Cidade:</h4>
                    <span><?php echo htmlspecialchars($evento['cidade']); ?></span>
                </div>
                <?php // Pode adicionar mais itens aqui se tiver dados como Horário ou Nível ?>
                </div>

            <div class="course-description">
                <h2>Detalhes do Evento</h2>
                <p><?php echo nl2br(htmlspecialchars($evento['detalhes'])); ?></p>
            </div>

            <div>
                <?php if ($tipo_usuario): ?>
                    <a href="block/status.php?id_evento=<?php echo htmlspecialchars($id_evento); ?>" class="enroll-button">
                        Participar / Desistir
                    </a>
                <?php else: ?>
                    <a href="registar.php" class="enroll-button">
                        Registar para participar
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>