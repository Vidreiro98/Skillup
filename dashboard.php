<?php
require_once 'db_connect.php';
session_start();

if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'gestor') {
    $gestor_id = $_SESSION['gestor_id'];

    $sql = "SELECT 
        id, nome, titulo, cidade, preco, localizacao, 
        vagas, gestor_id, detalhes
        FROM eventos 
        WHERE gestor_id = ?
        ORDER BY id ASC";
    $stmt =$conn->prepare($sql);
    $stmt->bind_param("i", $gestor_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if (!$result) {
        die("Erro na consulta SQL: " . $conn->error);
    }

    $stmt->close();
}else {header("Location: index.php");exit();}
    
?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Os meus cursos</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/card.css">
    <link rel="stylesheet" href="css/detail_grid.css">
</head>
<body>

    
    <?php include('block/header.php') ?>
    <h1>Os seus cursos</h1>
    <div>
        <a href="add_card.php">Adicionar um curso</a>
</div>   

    <div class="cards-container-teste">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card-evento">
    <div class="triangulo-vagas">
        <span>Vagas</span>
    </div>

    <!-- detalhes-evento como coluna, sem espaçamento extra (CSS cuida do gap) -->
    <div class="detalhes-evento">
        <h3 class="titulo"><?php echo htmlspecialchars($row['titulo']); ?></h3>
        <p class="gestor_id">Por: <?php echo htmlspecialchars($row['gestor_id']); ?></p>
        <p class="localizacao">Local: <?php echo htmlspecialchars($row['localizacao']); ?></p>
        <p class="preco">Preço: <?php echo htmlspecialchars($row['preco']); ?></p>
        <p class="cidade">cidade: <?php echo htmlspecialchars($row['cidade']); ?></p> <!-- faltava echo -->
    </div>

    <!-- carrossel em linha separada no mobile, ocupando 100% -->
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
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ações do evento numa linha separada, ocupando 100%, com lupa maior para mobile -->
    <div class="acoes-evento">
        <ul class="lista-acoes">
            <li><a href="add_card.php?id_evento=<?php echo $row['id']; ?>">Editar Evento</a></li>
            <li><a href="data.php?id_evento=<?php echo $row['id']; ?>">Dados do Evento</a></li>
            <li><a href='block/close_vagas.php?id_evento=<?php echo $row['id']; ?>'>Fechar vagas</a></li>

        </ul>
    </div>
</div>
</div><!--  card-evento -->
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