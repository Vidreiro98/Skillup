<?php
require_once '../db_connect.php';
session_start();

if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'gestor'){


$id_evento = $_GET['id_evento'];

if($id_evento){
    $stmt = $conn->prepare("UPDATE eventos SET vagas = 0 WHERE id = ?");
    $stmt->bind_param("i", $id_evento);
    $stmt->execute();
    $stmt->close();
    header("location: ../dashboard.php");
}else{
    header("location: ../index.php");
}}else{
    header("Location: ../index.php");exit();}
?>