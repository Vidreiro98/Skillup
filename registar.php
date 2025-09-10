<?php
require_once 'db_connect.php';
session_start();
    
//post method para user/gestor
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['login'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $password = htmlspecialchars($_POST['password'] ?? '');
    $dob = htmlspecialchars($_POST['dob'] ?? '');
    $gestor = isset($_POST['gestor']) ? 'Sim' : 'Não';
    $telefone = htmlspecialchars($_POST['telefone'] ?? '');
    $data_actual = date("Y-m-d H:i:s");


    if($gestor === true){
        $stmt = $pdo->prepare("INSERT INTO * FROM gestor
        (Nome,email,password,telefone,data_stamp,data_nascimento) 
        VALUES(?,?,?,?,?,?)");
        $stmt->execute([
            $nome,
            $email,
            $password,
            $telefone,
            $data_actual,
            $data_nascimento
        ]);
        $gestor = $stmt->fetch();
    }
    else{
        $stmt = $pdo->prepare("INSERT INTO utilizadores 
            (Nome, email, password, telefone, termos_condicoes, data_nascimento, aceite_newsletter) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $nome,
            $email,
            $password,
            $telefone,  // NULL ou valor 
            $termos_condicoes,
            $data_nascimento,
            $aceite_newsletter
        ]);

                if ($stmt->execute()) { echo "Registo efetuado com sucesso!"; }
                else { echo "Erro no registo: " . $stmt->error; }

                $stmt->close();
                $conn->close();
                
    }
}
    ?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Registo de Conta</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/registar_form.css"> 
    
</head>
<body>
    <?php include'block/header.php'?>
    

    <div class="form-container">
        <h1 class="form-title">Registo de Conta</h1>

        <div class="toggle-control">
            <span id="label-utilizador" class="toggle-label">Utilizador</span>
            <label class="toggle-switch">
                <input type="checkbox" id="managerToggle"><span class="slider"></span>
            </label>
            <span id="label-gestor" class="toggle-label">Gestor</span>
        </div>

        <form action="" method="POST" class="space-y-4">
            <div class="form-group">
                <label for="login" class="form-label">Login:</label>
                <input type="text" id="login" name="login" required class="form-input"></div>
            <div class="form-group">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" required class="form-input"></div>
            <div class="form-group">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" required class="form-input"></div>
            <div class="form-group">
                <label for="dob" class="form-label">Data de Nascimento:</label>
                <input type="time" id="dob" name="dob" required class="form-input"></div>
            <div id="telefoneField" class="form-group hidden">
                <label for="telefone" class="form-label">Telefone:</label>
                <input type="tel" id="telefone" name="telefone" class="form-input"></div>

            <input type="hidden" name="gestor" id="isManagerHiddenInput" value="0">
            <button type="submit" class="submit-button">
                Registar
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const managerToggle = document.getElementById('managerToggle'); // Obtém o elemento do checkbox do toggle
            const telefoneField = document.getElementById('telefoneField'); // Obtém o contêiner do campo de telefone
            const telefoneInput = document.getElementById('telefone'); // Obtém o input do telefone
            const isManagerHiddenInput = document.getElementById('isManagerHiddenInput'); // Obtém o input oculto para o estado de gestor
            const labelUtilizador = document.getElementById('label-utilizador'); // Obtém a etiqueta "Utilizador"
            const labelGestor = document.getElementById('label-gestor'); // Obtém a etiqueta "Gestor"

            // Função para atualizar o estado do formulário
            function updateFormState() {
                if (managerToggle.checked) { // Verifica se o toggle está marcado (registo de gestor)
                    telefoneField.classList.remove('hidden'); // Remove a classe 'hidden' para exibir o campo de telefone
                    telefoneInput.setAttribute('required', 'required'); // Torna o campo de telefone obrigatório
                    isManagerHiddenInput.value = '1'; // Define o valor do input oculto como '1' (é gestor)
                    labelUtilizador.classList.remove('text-blue'); // Remove a classe 'text-blue' da etiqueta "Utilizador"
                    labelUtilizador.classList.add('text-gray'); // Adiciona a classe 'text-gray' à etiqueta "Utilizador"
                    labelGestor.classList.remove('text-gray'); // Remove a classe 'text-gray' da etiqueta "Gestor"
                    labelGestor.classList.add('text-blue'); // Adiciona a classe 'text-blue' à etiqueta "Gestor"
                } else { // Se o toggle não estiver marcado (registo de utilizador comum)
                    telefoneField.classList.add('hidden'); // Adiciona a classe 'hidden' para esconder o campo de telefone
                    telefoneInput.removeAttribute('required'); // Remove o atributo 'required' do campo de telefone
                    isManagerHiddenInput.value = '0'; // Define o valor do input oculto como '0' (não é gestor)
                    labelUtilizador.classList.remove('text-gray'); // Remove a classe 'text-gray' da etiqueta "Utilizador"
                    labelUtilizador.classList.add('text-blue'); // Adiciona a classe 'text-blue' à etiqueta "Utilizador"
                    labelGestor.classList.remove('text-blue'); // Remove a classe 'text-blue' da etiqueta "Gestor"
                    labelGestor.classList.add('text-gray'); // Adiciona a classe 'text-gray' à etiqueta "Gestor"
                }
            }

            // Adiciona um listener para o evento de mudança do toggle
            managerToggle.addEventListener('change', updateFormState); // Ouve o evento de mudança no toggle e chama updateFormState

            // Garante que o estado inicial do formulário está correto
            updateFormState(); // Chama a função uma vez ao carregar a página para definir o estado inicial
        });
    </script>
</body>
</html>
