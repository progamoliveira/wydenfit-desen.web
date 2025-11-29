<?php
session_start();
if($_SESSION['tipo'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

include '../conexao.php';

$id = $_GET['id'];

// excluir o usuário do aluno
$conn->query("DELETE FROM usuarios WHERE aluno_id=$id");

// excluir o aluno
$conn->query("DELETE FROM membros WHERE id=$id");

header("Location: index.php");
?>
