<!-- calendario.php -->
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <title>Calendário Interativo</title>
    <style>
        /* Aqui colocas o CSS do teu calendário */
        .calendar-day { border: 1px solid #ccc; padding: 10px; cursor: pointer; }
        .calendar-day.selected { background-color: #b3e6ff; }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 5px; }
        .calendar-day-header { font-weight: bold; text-align: center; }
        .date-time-popup {
            position: absolute;
            display: none;
            background: white;
            border: 1px solid #ccc;
            padding: 10px;
            z-index: 999;
            flex-direction: column;
        }
    </style>
</head>
<body>

<h1>Seleciona os Dias e Horários</h1>

<form action="calendario.php" method="post">
    <!-- Inputs de horários gerais -->
    <label>Hora de início (geral): <input type="time" id="general-start-time" value="09:00"></label>
    <label>Hora de fim (geral): <input type="time" id="general-end-time" value="17:00"></label>

    <!-- Calendário será renderizado aqui -->
    <div>
        <button type="button" id="prev-month">← Mês anterior</button>
        <button type="button" id="next-month">Mês seguinte →</button>
        <h2 id="calendar-header"></h2>
        <div id="calendar-grid-container"></div>
    </div>

    <!-- Campo escondido para enviar os dados em JSON -->
    <input type="hidden" id="selected-dates-input" name="selected_dates">

    <button type="submit">Submeter Seleção</button>
</form>

<?php
// 👇 Processar os dados depois do submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = $_POST['selected_dates'] ?? '';
    $dados = json_decode($json, true);

    echo "<h2>Datas Selecionadas:</h2>";
    if ($dados) {
        echo "<ul>";
        foreach ($dados as $data => $info) {
            echo "<li><strong>$data</strong> | Início: {$info['inicio']} | Fim: {$info['fim']}</li>";
        }
        echo "</ul>";
    } else {
        echo "Nenhuma data selecionada.";
    }
}
?>

<!-- Aqui vem o teu script JavaScript -->
<script>
    // TODO: Copia aqui todo o teu script JS original (sem <script> duplo)
</script>

</body>
</html>
