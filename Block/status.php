<?php
require_once '../db_connect.php';
session_start();

if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'utilizador') {
    $id_evento = $_GET['id_evento'] ;
    $id_utilizador = $_SESSION['user_id'];


    $stmt = $conn->prepare("SELECT status FROM agendamentos WHERE id_utilizador = ? AND id_evento = ? ORDER BY data_agendamento DESC LIMIT 1"); 
    $stmt->bind_param("ii", $id_utilizador, $id_evento);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $ultimo_status = $row['status'] ?? null;

    if ($ultimo_status === null || $ultimo_status === 'desistiu') {
        $status = 'confirmado';
        $stmt = $conn->prepare("INSERT INTO agendamentos (id_utilizador, id_evento, status) VALUES (?, ?, ?)"); 
        $stmt->bind_param("iis", $id_utilizador, $id_evento,$status); 
        $stmt->execute();
        $stmt->close();
        header("Location: ../profile.php");
        exit();
    } else if ($ultimo_status === 'confirmado') {
        $status = 'desistiu';
        $stmt = $conn->prepare("INSERT INTO agendamentos (id_utilizador, id_evento, status) VALUES (?, ?, ?)"); 
        $stmt->bind_param("iis", $id_utilizador, $id_evento, $status); 
        $stmt->execute();
        $stmt->close();
        header("Location: ../profile.php");
        exit();
    }

} else {
    header("Location: ../registar.php");
    exit();
}
?>
