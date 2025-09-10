<?php
$tipo_usuario = $_SESSION['user_type'] ?? 'null'; 


$sql = "SELECT 
    id, nome, titulo, cidade, preco, localizacao, 
    vagas, gestor_id, detalhes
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
    <title>Os meus cursos</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/detail_grid.css">
    <link rel="stylesheet" href="css/card.css">
</head>
<body>

    <header>
        <h1>Os seus cursos</h1>
        </header>

    <div class="cards-container">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card-evento">
                <div class="triangulo-vagas">
                    <span>Vagas</span>
                </div>

                <div class="detalhes-evento">
                    <h3 class="titulo"><?php echo htmlspecialchars($row['titulo']); ?></h3>
                    <p class="gestor_id">Por: <?php echo htmlspecialchars($row['gestor_id']); ?></p>
                    <p class="localizacao">Local: <?php echo htmlspecialchars($row['localizacao']); ?></p>
                    <p class="preco">Preço: <?php echo htmlspecialchars($row['preco']); ?></p>
                    <p class="cidade">cidade: <?php htmlspecialchars($row['cidade']); ?></p>
                </div>

                <div class="carrossel-imagens" data-evento-id="<?php echo $row['id']; ?>">
                    <?php
                    $evento_id = $row['id'];
                    $query_imgs = "SELECT img FROM imagens_evento WHERE id_evento = $evento_id ORDER BY id ASC";
                    $resultado_imgs = $conn->query($query_imgs);
                    $imagens = [];
                    while ($img = $resultado_imgs->fetch_assoc()) {
                        $imagens[] = $img['img'];
                    }
                    ?>
                    <?php if (count($imagens) > 0): ?>
                        <div class="carrossel-container" data-evento-id="<?php echo $row['id']; ?>">
                            <div class="carrossel" id="carrossel-<?php echo $row['id']; ?>">
                                <?php foreach ($imagens as $img): ?>
                                    <img class="carrossel-img" src="<?php echo htmlspecialchars($img); ?>" alt="Imagem do evento">
                                <?php endforeach; ?>
                            </div> <!--  carrossel -->
                        </div> <!--  carrossel-container -->
                    <?php endif; ?>
                </div> <!--  carrossel-imagens -->

                <div class="acoes-evento">
                    <?php if ($tipo_usuario === 'gestor'): ?>
                        <ul class="lista-acoes">
                            <li><a href="edit.php?id_evento=<?php echo $row['id']; ?>">Editar Evento</a></li>
                            <li><a href="data.php?id_evento=<?php echo $row['id']; ?>">Dados do Evento</a></li>
                        </ul>
                    <?php else: ?>
                        <a href="details.php?id_evento=<?php echo $row['id']; ?>" class="btn-detalhes" title="Ver detalhes do evento">&#128269;</a>
                    <?php endif; ?>
                </div> <!--  acoes-evento -->

            </div> <!--  card-evento -->
        <?php endwhile; ?>
    <?php else: ?>
        <p>Nenhum evento disponível.</p>
    <?php endif; ?>

</div> <!-- cards-container -->

<?php $conn->close(); ?>


<script>
document.querySelectorAll('.carrossel').forEach(carrossel => {
    const imagens = carrossel.querySelectorAll('.carrossel-img');
    let index = 1; // começar na imagem principal

    function updateCarrossel() {
        const imgWidth = imagens[0].offsetWidth + 20; // largura + gap
        let offset;
        if (index === 0) {
            offset = 0;
        } else {
            offset = (index * imgWidth) - (imgWidth * 0.15);
        }
        carrossel.style.transform = `translateX(-${offset}px)`;
    }

    carrossel.addEventListener('click', (e) => {
        const x = e.clientX;
        const width = window.innerWidth;
        if (x < width / 2 && index > 0) {
            index--;
        } else if (x > width / 2 && index < imagens.length - 1) {
            index++;
        }
        updateCarrossel();
    });

    window.addEventListener('load', updateCarrossel);
    window.addEventListener('resize', updateCarrossel);
});



</script>


</body>
</html>