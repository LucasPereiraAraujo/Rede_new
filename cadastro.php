<?php
session_start();
if (isset($_SESSION["usuario"])) {
    header("Location: feed.php");
    exit;
}

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"]);
    $senha = trim($_POST["senha"]);
    $confirmar = trim($_POST["confirmar"]);

    if ($usuario === "" || $senha === "" || $confirmar === "") {
        $erro = "Preencha todos os campos!";
    } elseif ($senha !== $confirmar) {
        $erro = "As senhas não coincidem!";
    } else {
        $_SESSION["usuario"] = $usuario;
        $_SESSION["posts"] = [];
        header("Location: feed.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro - Rede Social</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
<div class="card shadow p-4" style="width: 350px;">
<h4 class="text-center mb-4">Criar Conta</h4>
<?php if ($erro): ?>
<div class="alert alert-danger py-2"><?= $erro ?></div>
<?php endif; ?>
<form method="POST">
<div class="mb-3">
<label class="form-label">Usuário:</label>
<input type="text" name="usuario" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Senha:</label>
<input type="password" name="senha" class="form-control" required>
</div>
<div class="mb-3">
<label class="form-label">Confirmar senha:</label>
<input type="password" name="confirmar" class="form-control" required>
</div>
<button type="submit" class="btn btn-primary w-100">Cadastrar</button>
</form>
<p class="text-center mt-3 mb-0"><a href="index.php">Voltar ao login</a></p>
</div>
</body>
</html>