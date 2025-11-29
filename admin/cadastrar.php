<?php
session_start();
if($_SESSION['tipo'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

include '../conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome     = $_POST['nome'];
    $email    = $_POST['email'];
    $telefone = $_POST['telefone'];
    $modalidade    = $_POST['modalidade'];
    $senha    = md5($_POST['senha']);

    // inserir aluno
    $conn->query("INSERT INTO membros (nome, email, telefone, modalidade) 
                  VALUES ('$nome','$email','$telefone','$modalidade')");

    $aluno_id = $conn->insert_id;

    // inserir usuário aluno
    $conn->query("INSERT INTO usuarios (usuario, senha, tipo, aluno_id) 
                  VALUES ('$email', '$senha', 'aluno', '$aluno_id')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cadastrar Aluno</title>
<link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<h1>Cadastrar Novo Aluno</h1>

<form method="post">
    <label>Nome:</label>
    <input type="text" name="nome" required>

    <label>Email (será o login do aluno):</label>
    <input type="email" name="email" required>

    <label>Telefone:</label>
    <input type="text" name="telefone">

    <label>Modalidade:</label>
    <input type="text" name="modalidade" required>

    <label>Senha do Aluno:</label>
    <input type="password" name="senha" required>

    <button type="submit">Cadastrar</button>
</form>

<a href="index.php">Voltar</a>
<script>
// Confirmação para ações importantes do admin
function confirmarAcao(mensagem, evento) {
    if (!confirm(mensagem)) {
        evento.preventDefault();
    }
}

// Confirma antes de cadastrar um novo aluno
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    if (form) {
        form.addEventListener("submit", function (e) {
            const confirmar = confirm("Tem certeza que deseja cadastrar este aluno?");
            if (!confirmar) {
                e.preventDefault();
            }
        });
    }
});

// Função genérica para botões de EXCLUIR
function confirmarExclusao(evento) {
    if (!confirm("Deseja realmente excluir este registro? Esta ação não pode ser desfeita!")) {
        evento.preventDefault();
    }
}

// Aviso caso o admin tente sair sem salvar mudanças
let alterou = false;

document.addEventListener("input", () => {
    alterou = true;
});

window.addEventListener("beforeunload", (e) => {
    if (alterou) {
        e.preventDefault();
        e.returnValue = "Você tem alterações não salvas. Deseja realmente sair?";
    }
});
</script>

</body>
</html>
