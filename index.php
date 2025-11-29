<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $senha = md5($_POST['senha']);

    $res = $conn->query("SELECT * FROM usuarios WHERE usuario='$usuario' AND senha='$senha'");

    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        $_SESSION['usuario'] = $row['usuario'];
        $_SESSION['tipo'] = $row['tipo'];
        $_SESSION['aluno_id'] = $row['aluno_id'];

        if($row['tipo'] == 'admin'){
            header("Location: admin/index.php");
        } else {
            header("Location: aluno/index.php");
        }
        exit;
    } else {
        $erro = "Usuário ou senha incorretos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <script src="js/script.js"></script> 
    </body>
</html>

<h1>Login no Sistema</h1>

<?php if(isset($erro)) echo "<p class='erro'>$erro</p>"; ?>

<form method="post">
    <label>Usuário:</label>
    <input type="text" name="usuario" required>

    <label>Senha:</label>
    <input type="password" name="senha" required>

    <button type="submit">Entrar</button>
</form>

</body>
</html>
