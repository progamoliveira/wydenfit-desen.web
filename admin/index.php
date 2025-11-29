<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['tipo'] != 'admin'){
    header("Location: ../index.php");
    exit;
}
include '../conexao.php';

$result = $conn->query("SELECT * FROM membros");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Admin - Lista de Membros</title>
<link rel="stylesheet" href="../css/estilo.css">
</head>
<body>

<h1>Área Administrativa</h1>

<a href="cadastrar.php" class="botao">Cadastrar Novo Membro</a>
<a href="logout.php" class="botao sair">Sair</a>

<table>
<tr>
<th>Nome</th>
<th>Email</th>
<th>Telefone</th>
<th>Modalidade</th>
<th>Ações</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['nome'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['telefone'] ?></td>
<td><?= $row['modalidade'] ?></td>
<td>
    <a href="editar.php?id=<?= $row['id'] ?>">Editar</a> |
    <a href="excluir.php?id=<?= $row['id'] ?>" onclick="return confirm('Excluir membro?')">Excluir</a>
</td>
</tr>
<?php endwhile; ?>

</table>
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
