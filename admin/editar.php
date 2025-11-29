<?php
session_start();
if($_SESSION['tipo'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

include '../conexao.php';

$id = $_GET['id'];

$aluno = $conn->query("SELECT * FROM membros WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome     = $_POST['nome'];
    $email    = $_POST['email'];
    $telefone = $_POST['telefone'];
    $modalidade    = $_POST['modalidade'];

    $conn->query("UPDATE membros SET 
                  nome='$nome',
                  email='$email',
                  telefone='$telefone',
                  modalidade='$modalidade'
                  WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Membro</title>
<link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<h1>Editar Membro</h1>

<form method="post">
    <label>Nome:</label>
    <input type="text" name="nome" value="<?= $aluno['nome'] ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $aluno['email'] ?>" required>

    <label>Telefone:</label>
    <input type="text" name="telefone" value="<?= $aluno['telefone'] ?>">

    <label>Modalidade:</label>
    <input type="text" name="modalidade" value="<?= $aluno['modalidade'] ?>" required>

    <button type="submit">Salvar</button>
</form>

<a href="index.php">Voltar</a>

</body>
</html>
