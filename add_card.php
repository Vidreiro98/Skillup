<?php
require_once 'db_connect.php';
session_start();


if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'owner') {
    header('Location: acesso_negado.php'); 
    exit();
}


$nome = '';
$titulo = '';
$detalhes = '';
$preco = 0.00;
$vagas = 0;
$status = 'ativo';
$gestor_id = $_SESSION['user_id'] ?? 1;
$localizacao = '';
$cidade = '';
$id_evento = null;


if (isset($_GET['id_evento'])) {
    $id_evento = (int)$_GET['id_evento'];
    $stmt = $conn->prepare("SELECT * FROM eventos WHERE id = ? AND gestor_id = ?");
    $stmt->bind_param("ii", $id_evento, $gestor_id); 
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nome = $row['nome'];
        $titulo = $row['titulo'];
        $detalhes = $row['detalhes'];
        $preco = $row['preco'];
        $vagas = $row['vagas'];
        $status = $row['status'];
        $gestor_id = $row['gestor_id'];
        $localizacao = $row['localizacao'];
        $cidade = $row['cidade'];
    } else {
        echo "Evento não encontrado ou acesso negado.";
        exit();
    }
    $stmt->close();
}
if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'gestor') {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
         $nome = trim($_POST['nome'] ?? '');
    $titulo = trim($_POST['titulo'] ?? '');
    $detalhes = trim($_POST['detalhes'] ?? '');
    $preco = floatval($_POST['preco'] ?? 0);
    $vagas = intval($_POST['vagas'] ?? 0);
    $status = $_POST['status'] ?? 'ativo';
    $localizacao = trim($_POST['localizacao'] ?? '');
    $cidade = trim($_POST['cidade'] ?? '');

        if (empty($nome) || empty($titulo) || empty($detalhes) || empty($localizacao) || empty($cidade)) {
            echo "<script>alert('Por favor, preencha todos os campos obrigatórios.');</script>";
        } else {
            if ($id_evento) {
                $stmt = $conn->prepare("UPDATE eventos SET nome=?, titulo=?, detalhes=?, preco=?, vagas=?, status=?, gestor_id=?, localizacao=?, cidade=? WHERE id=?");
                $stmt->bind_param("sssdisissi", $nome, $titulo, $detalhes, $preco, $vagas, $status, $gestor_id, $localizacao, $cidade, $id_evento);

                if ($stmt->execute()) {

                if (!empty($_POST['image_urls']) && is_array($_POST['image_urls'])) {
                    $stmt_img = $conn->prepare("UPDATE imagens_evento SET(id_evento, img) VALUES (?, ?)");
                    foreach ($_POST['image_urls'] as $img_url) {
                        $img_url = trim($img_url);
                        if (!empty($img_url)) {
                            $stmt_img->bind_param("is", $id_evento, $img_url);
                            $stmt_img->execute();
                        }
                    }
                    $stmt_img->close(); 
                }

                // UPDATE de dias e horários
                if (!empty($_POST['selected_dates'])) {
                    $selected_dates_data = json_decode($_POST['selected_dates'], true);
                    if ($selected_dates_data) {
                        $stmt_dia = $conn->prepare("UPDATE INTO dia_evento (id_evento, data_inicio, data_fim) VALUES (?, ?, ?)");
                        foreach ($selected_dates_data as $times) {
                            $data_inicio = $times['inicio'];
                            $data_fim = $times['fim'];
                            $stmt_dia->bind_param("iss", $id_evento, $data_inicio, $data_fim);
                            $stmt_dia->execute();
                        }
                        $stmt_dia->close(); 
                    }
                }
            }
            } else {
                $stmt = $conn->prepare("INSERT INTO eventos (nome, titulo, detalhes, preco, vagas, status, gestor_id, localizacao, cidade, data_criacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssdisisss", $nome, $titulo, $detalhes, $preco, $vagas, $status, $gestor_id, $localizacao, $cidade, $data_criacao);
            

            if ($stmt->execute()) {
                $id_evento = $id_evento ?: $stmt->insert_id; // ✅ Correção para garantir id_evento após INSERT

                // INSERT de imagens
                if (!empty($_POST['image_urls']) && is_array($_POST['image_urls'])) {
                    $stmt_img = $conn->prepare("INSERT INTO imagens_evento (id_evento, img) VALUES (?, ?)");
                    foreach ($_POST['image_urls'] as $img_url) {
                        $img_url = trim($img_url);
                        if (!empty($img_url)) {
                            $stmt_img->bind_param("is", $id_evento, $img_url);
                            $stmt_img->execute();
                        }
                    }
                    $stmt_img->close(); 
                }

                // INSERT de dias e horários
                if (!empty($_POST['selected_dates'])) {
                    $selected_dates_data = json_decode($_POST['selected_dates'], true);
                    if ($selected_dates_data) {
                        $stmt_dia = $conn->prepare("INSERT INTO dia_evento (id_evento, data_inicio, data_fim) VALUES (?, ?, ?)");
                        foreach ($selected_dates_data as $times) {
                            $data_inicio = $times['inicio'];
                            $data_fim = $times['fim'];
                            $stmt_dia->bind_param("iss", $id_evento, $data_inicio, $data_fim);
                            $stmt_dia->execute();
                        }
                        $stmt_dia->close(); 
                    }
                }
            }

                echo "<script>alert('Evento salvo com sucesso!');</script>"; 
            } 
            $stmt->close();
        }
    }
} else {
    header("Location: index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Novo Evento</title>
    <link rel="stylesheet" href="css/new_card.css">
    
</head>
<body>
    <?php include 'block/header.php'?>
    <div class="container">
        <h1>Adicionar Novo Evento</h1>
        
        <form action="add_card.php" method="post" enctype="multipart/form-data">
            
            <div class="form-section">
                <h2>Detalhes do Evento</h2>
                <div class="form-group">
                    <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" class="form-control" id="nome" name="nome" required value="<?= htmlspecialchars($nome) ?>"> 
            </div>

            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" class="form-control" id="titulo" name="titulo" required value="<?= htmlspecialchars($titulo) ?>">
            </div>

            <div class="form-group">
                <label for="detalhes">Detalhes</label>
                <textarea class="form-control" id="detalhes" name="detalhes" required><?= htmlspecialchars($detalhes) ?></textarea> 
            </div>

            <div class="form-group">
                <label for="preco">Preço</label>
                <input type="number" class="form-control" id="preco" name="preco" step="0.01" value="<?= htmlspecialchars($preco ?: '0.00') ?>"> 
            </div>

            <div class="form-group">
                <label for="vagas">Vagas</label>
                <input type="number" class="form-control" id="vagas" name="vagas" required value="<?= htmlspecialchars($vagas ?: '0') ?>"> 
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control" id="status" name="status">
                <option value="ativo" <?= $status === 'ativo' ? 'selected' : '' ?>>Ativo</option> 
                <option value="pendente" <?= $status === 'pendente' ? 'selected' : '' ?>>Pendente</option> 
                <option value="cancelado" <?= $status === 'cancelado' ? 'selected' : '' ?>>Cancelado</option> 
                </select>
            </div>

            <div class="form-group">
                <label for="gestor_id">Gestor</label>
                <input type="number" class="form-control" id="gestor_id" name="gestor_id" value="<?= htmlspecialchars($gestor_id ?: '1') ?>" required> 
            </div>

            <div class="form-group">
                <label for="localizacao">Localização</label>
                <input type="text" class="form-control" id="localizacao" name="localizacao" required value="<?= htmlspecialchars($localizacao) ?>"> 
            </div>

            <div class="form-group">
                <label for="cidade">Cidade</label>
                <input type="text" class="form-control" id="cidade" name="cidade" required value="<?= htmlspecialchars($cidade) ?>"> 
            </div>
            </div>

            <!-- Adicionar Imagens -->
            <div class="form-section">
            <h2>Imagens do Evento</h2>
            <div id="image-urls-container" class="image-inputs-container">

                <?php if (!empty($image_urls)): ?>
                    <?php foreach ($image_urls as $url): ?>
                        <div class="image-input-item">
                            <input type="text" name="image_urls[]" placeholder="URL da imagem" value="<?= htmlspecialchars($url) ?>">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Se não tiver imagens, mostra só um input vazio -->
                    <div class="image-input-item">
                        <input type="text" name="image_urls[]" placeholder="URL da imagem">
                    </div>
                <?php endif; ?>

            </div>
            <button type="button" class="add-image-btn" id="add-image-field">Adicionar Mais Imagem</button>
            </div>

            <!-- Calendário de Disponibilidade -->
            <div class="form-section">
                <h2>Disponibilidade do Evento</h2>

                <div class="general-time-inputs">
                    <label for="general-start-time">Horário de Início (Geral):</label>
                    <input type="time" id="general-start-time" value="09:00">
                    <label for="general-end-time">Horário de Fim (Geral):</label>
                    <input type="time" id="general-end-time" value="17:00">
                </div>

                <div class="calendar-container">
                    <div class="calendar-controls">
                        <button type="button" id="prev-month">Mês Anterior</button>
                        <div class="calendar-header" id="calendar-header"></div>
                        <button type="button" id="next-month">Próximo Mês</button>
                    </div>
                    <div id="calendar-grid-container">
                        <!-- O calendário será gerado aqui pelo JavaScript -->
                    </div>
                </div>
                <input type="hidden" name="selected_dates" id="selected-dates-input">
            </div>

            <div class="form-group">
                <input type="submit" value="<?php 
                if (!isset($_GET['id_evento']))
                {echo "Criar Evento";} else {echo "Update Evento";}?>">
            </div>
        </form>
    </div>







<script>
        // --- Script para Adicionar Imagens Dinamicamente ---
        document.getElementById('add-image-field').addEventListener('click', function() {
            const container = document.getElementById('image-urls-container');
            const newItem = document.createElement('div');
            newItem.classList.add('image-input-item');
            newItem.innerHTML = `
                <input type="text" name="image_urls[]" placeholder="URL da imagem">
            `;
            container.appendChild(newItem);
        });

        // --- Script para o Calendário ---
        const calendarGridContainer = document.getElementById('calendar-grid-container');
        const calendarHeader = document.getElementById('calendar-header');
        const prevMonthBtn = document.getElementById('prev-month');
        const nextMonthBtn = document.getElementById('next-month');
        const generalStartTimeInput = document.getElementById('general-start-time');
        const generalEndTimeInput = document.getElementById('general-end-time');
        const selectedDatesInput = document.getElementById('selected-dates-input'); // Campo oculto para enviar as datas

        let currentMonth = new Date().getMonth();
        let currentYear = new Date().getFullYear();

        // Armazena as datas selecionadas e seus horários (formato: { 'YYYY-MM-DD': { inicio: 'YYYY-MM-DD HH:MM:SS', fim: 'YYYY-MM-DD HH:MM:SS' } })
        let selectedDates = {};

        // Função para formatar a data para 'YYYY-MM-DD'
        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        // Função para formatar datetime para 'YYYY-MM-DD HH:MM:SS'
        function formatDateTime(date, time) {
            const dateStr = formatDate(date);
            return `${dateStr} ${time}:00`; // Adiciona :00 para segundos
        }

        function renderCalendar(month, year) {
            calendarGridContainer.innerHTML = ''; // Limpar calendário existente
            calendarHeader.textContent = new Date(year, month).toLocaleString('pt-PT', { month: 'long', year: 'numeric' });

            const firstDayOfMonth = new Date(year, month, 1).getDay(); // 0 = Domingo, 1 = Segunda...
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            const monthDiv = document.createElement('div');
            monthDiv.classList.add('month-section');

            // Cabeçalho do mês com checkbox "Selecionar Todos"
            const monthHeaderDiv = document.createElement('div');
            monthHeaderDiv.classList.add('month-header');
            const monthTitle = document.createElement('h3');
            monthTitle.textContent = new Date(year, month).toLocaleString('pt-PT', { month: 'long', year: 'numeric' });
            monthHeaderDiv.appendChild(monthTitle);

            const selectAllLabel = document.createElement('label');
            selectAllLabel.innerHTML = `
                Selecionar Todos
                <input type="checkbox" class="select-all-days-checkbox" data-month="${month}" data-year="${year}">
            `;
            monthHeaderDiv.appendChild(selectAllLabel);
            monthDiv.appendChild(monthHeaderDiv);

            const calendarGrid = document.createElement('div');
            calendarGrid.classList.add('calendar-grid');

            const dayNames = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
            dayNames.forEach(dayName => {
                const dayHeader = document.createElement('div');
                dayHeader.classList.add('calendar-day-header');
                dayHeader.textContent = dayName;
                calendarGrid.appendChild(dayHeader);
            });

            // Preencher dias vazios no início do mês
            for (let i = 0; i < firstDayOfMonth; i++) {
                const emptyDay = document.createElement('div');
                emptyDay.classList.add('calendar-day');
                calendarGrid.appendChild(emptyDay);
            }

            // Preencher dias do mês
            for (let day = 1; day <= daysInMonth; day++) {
                const date = new Date(year, month, day);
                const dateString = formatDate(date);

                const dayElement = document.createElement('div');
                dayElement.classList.add('calendar-day');
                dayElement.textContent = day;
                dayElement.dataset.date = dateString; // Armazena a data completa no elemento

                if (selectedDates[dateString]) {
                    dayElement.classList.add('selected');
                }

                dayElement.addEventListener('click', function() {
                    toggleDaySelection(dateString, dayElement);
                });
                calendarGrid.appendChild(dayElement);
            }

            monthDiv.appendChild(calendarGrid);
            calendarGridContainer.appendChild(monthDiv);

            // Adicionar listener para o checkbox "Selecionar Todos"
            const selectAllCheckbox = monthDiv.querySelector('.select-all-days-checkbox');
            selectAllCheckbox.addEventListener('change', function() {
                const isChecked = this.checked;
                const daysInGrid = calendarGrid.querySelectorAll('.calendar-day[data-date]');
                daysInGrid.forEach(dayElement => {
                    const dateStr = dayElement.dataset.date;
                    if (isChecked) {
                        if (!selectedDates[dateStr]) {
                            // Aplicar horários gerais se não houver um horário específico já definido
                            const start = formatDateTime(new Date(dateStr), generalStartTimeInput.value);
                            const end = formatDateTime(new Date(dateStr), generalEndTimeInput.value);
                            selectedDates[dateStr] = { inicio: start, fim: end, type: 'general' };
                            dayElement.classList.add('selected');
                        }
                    } else {
                        delete selectedDates[dateStr];
                        dayElement.classList.remove('selected');
                    }
                });
                updateHiddenInput();
            });

            // Se todos os dias já estão selecionados, marcar o checkbox "Selecionar Todos"
            const allDaysInMonth = Array.from({ length: daysInMonth }, (_, i) => formatDate(new Date(year, month, i + 1)));
            const allSelectedInMonth = allDaysInMonth.every(dateStr => selectedDates[dateStr]);
            if (allSelectedInMonth) {
                selectAllCheckbox.checked = true;
            }
        }

        // Pop-up de Data/Hora
        let dateTimePopup = document.createElement('div');
        dateTimePopup.classList.add('date-time-popup');
        dateTimePopup.innerHTML = `
            <label for="popup-start-time">Início:</label>
            <input type="datetime-local" id="popup-start-time">
            <label for="popup-end-time">Fim:</label>
            <input type="datetime-local" id="popup-end-time">
            <button id="save-date-time">Guardar Horário</button>
        `;
        document.body.appendChild(dateTimePopup);

        let currentDayElement = null; // Para saber qual dia está sendo editado no pop-up

        function toggleDaySelection(dateString, dayElement) {
            // Fechar qualquer pop-up aberto
            dateTimePopup.style.display = 'none';

            if (selectedDates[dateString]) {
                // Dia já selecionado, desmarcar
                delete selectedDates[dateString];
                dayElement.classList.remove('selected');
            } else {
                // Dia não selecionado, marcar e abrir pop-up para horários
                dayElement.classList.add('selected');
                currentDayElement = dayElement; // Armazenar referência ao elemento do dia

                // Posicionar o pop-up
                const rect = dayElement.getBoundingClientRect();
                dateTimePopup.style.top = `${rect.bottom + window.scrollY + 10}px`;
                dateTimePopup.style.left = `${rect.left + window.scrollX + rect.width / 2}px`;
                dateTimePopup.style.transform = `translateX(-50%)`;

                // Preencher pop-up com horários gerais como padrão
                const defaultStartTime = generalStartTimeInput.value;
                const defaultEndTime = generalEndTimeInput.value;

                // Concatenar a data com os horários gerais para datetime-local
                const fullDefaultStart = `${dateString}T${defaultStartTime}`;
                const fullDefaultEnd = `${dateString}T${defaultEndTime}`;

                document.getElementById('popup-start-time').value = fullDefaultStart;
                document.getElementById('popup-end-time').value = fullDefaultEnd;

                // Se houver horários específicos para este dia, usá-los
                if (selectedDates[dateString] && selectedDates[dateString].type === 'specific') {
                    document.getElementById('popup-start-time').value = selectedDates[dateString].inicio.substring(0, 16); // YYYY-MM-DDTHH:MM
                    document.getElementById('popup-end-time').value = selectedDates[dateString].fim.substring(0, 16);
                }

                dateTimePopup.style.display = 'flex'; // Exibir o pop-up
            }
            updateHiddenInput();
        }

        // Lidar com o botão "Guardar Horário" no pop-up
        document.getElementById('save-date-time').addEventListener('click', function() {
            if (currentDayElement) {
                const dateString = currentDayElement.dataset.date;
                const popupStartTime = document.getElementById('popup-start-time').value;
                const popupEndTime = document.getElementById('popup-end-time').value;

                if (popupStartTime && popupEndTime) {
                    // Formatar para YYYY-MM-DD HH:MM:SS para a base de dados
                    const startFull = new Date(popupStartTime).toISOString().slice(0, 19).replace('T', ' ');
                    const endFull = new Date(popupEndTime).toISOString().slice(0, 19).replace('T', ' ');

                    selectedDates[dateString] = {
                        inicio: startFull,
                        fim: endFull,
                        type: 'specific' // Marcar como horário específico
                    };
                } else {
                    // Se os campos de data/hora do pop-up estiverem vazios, remover a seleção ou reverter para geral
                    delete selectedDates[dateString]; // Ou poderia reverter para horário geral
                    currentDayElement.classList.remove('selected');
                }
                dateTimePopup.style.display = 'none'; // Esconder o pop-up
                updateHiddenInput();
            }
        });

        // Fechar o pop-up se clicar fora dele
        document.addEventListener('click', function(event) {
            const isClickInsidePopup = dateTimePopup.contains(event.target);
            const isClickOnDay = event.target.classList.contains('calendar-day');

            if (!isClickInsidePopup && !isClickOnDay && dateTimePopup.style.display === 'flex') {
                dateTimePopup.style.display = 'none';
            }
        });


        // Atualizar o campo oculto com os dados JSON
        function updateHiddenInput() {
            selectedDatesInput.value = JSON.stringify(selectedDates);
        }

        // Navegação do calendário
        prevMonthBtn.addEventListener('click', function() {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar(currentMonth, currentYear);
        });

        nextMonthBtn.addEventListener('click', function() {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar(currentMonth, currentYear);
        });

        // Event listeners para os campos de horário geral
        generalStartTimeInput.addEventListener('change', updateGeneralTimes);
        generalEndTimeInput.addEventListener('change', updateGeneralTimes);

        function updateGeneralTimes() {
            const generalStartTime = generalStartTimeInput.value;
            const generalEndTime = generalEndTimeInput.value;

            // Percorrer todas as datas selecionadas
            for (const dateStr in selectedDates) {
                // Atualizar apenas as datas que não têm um horário específico definido (type !== 'specific')
                if (selectedDates[dateStr].type !== 'specific') {
                    const dateObj = new Date(dateStr);
                    selectedDates[dateStr].inicio = formatDateTime(dateObj, generalStartTime);
                    selectedDates[dateStr].fim = formatDateTime(dateObj, generalEndTime);
                }
            }
            updateHiddenInput();
        }

        // Inicializar o calendário e o campo oculto ao carregar a página
        renderCalendar(currentMonth, currentYear);
        updateHiddenInput(); // Assegurar que o campo oculto é inicializado mesmo sem interações
    </script>
</body>
</html>
