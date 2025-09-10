<?php
$tipo_usuario = $_SESSION['user_type'] ?? 'null'; 

$sql = "SELECT 
    id, nome, titulo, cidade, preco, localizacao, vagas, vagas_inicial,
    utilizadores_id, detalhes
FROM eventos
ORDER BY id ASC";
$result = $conn->query($sql);
if (!$result) {
    die("Erro na consulta SQL: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos Disponíveis</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/card.css">
</head>
<body>

<header>
    <h1>Descubra os Nossos Cursos</h1>
</header>

<div class="cards-container">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card-evento">
                <!-- Imagem -->
                <div class="card-image">
                    <?php
                    $evento_id = $row['id'];
                    $query_imgs = "SELECT img FROM imagens_evento WHERE id_evento = $evento_id ORDER BY id ASC LIMIT 1";
                    $resultado_imgs = $conn->query($query_imgs);
                    $imgSrc = "imgs/default.jpg"; // fallback
                    if ($resultado_imgs && $resultado_imgs->num_rows > 0) {
                        $imgRow = $resultado_imgs->fetch_assoc();
                        $imgSrc = $imgRow['img'];
                    }
                    ?>
                    <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="Imagem do curso">
                </div>

                <!-- Conteúdo -->
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($row['titulo']); ?></h3>
                    <p><strong>Cidade:</strong> <?php echo htmlspecialchars($row['cidade']); ?></p>
                    <p><strong>Vagas:</strong> <?php echo htmlspecialchars($row['vagas']); ?> / <?php echo htmlspecialchars($row['vagas_inicial']); ?></p>
                </div>

                <!-- Botão -->
                <div class="card-footer">
                    <a href="details.php?id_evento=<?php echo $row['id']; ?>" class="btn-curso">Ver Curso</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Nenhum evento disponível.</p>
    <?php endif; ?>
</div>

<?php $conn->close(); ?>
</body>
</html>
