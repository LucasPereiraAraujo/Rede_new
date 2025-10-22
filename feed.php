<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["conteudo"])) {
    $texto = trim($_POST["conteudo"]);
    if ($texto !== "") {
        $_SESSION["posts"][] = ["usuario" => $_SESSION["usuario"], "texto" => htmlspecialchars($texto), "curtidas" => 0];
    }
}

if (isset($_GET["curtir"])) {
    $i = intval($_GET["curtir"]);
    if (isset($_SESSION["posts"][$i])) $_SESSION["posts"][$i]["curtidas"]++;
    header("Location: feed.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Feed</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-light bg-white shadow-sm px-3">
<span class="navbar-brand">Olá, <?= htmlspecialchars($_SESSION["usuario"]) ?> 👋</span>
<a href="logout.php" class="btn btn-danger">Sair</a>
</nav>

<div class="container mt-4" style="max-width: 650px;">
<form method="POST" class="mb-4">
<textarea name="conteudo" class="form-control mb-2" rows="3" placeholder="O que está acontecendo?" required></textarea>
<button type="submit" class="btn btn-success w-100">Postar</button>
</form>

<?php if (empty($_SESSION["posts"])): ?>
<p class="text-center text-muted">Nenhum post ainda.</p>
<?php else: ?>
<?php foreach (array_reverse($_SESSION["posts"], true) as $i => $p): ?>
<div class="card mb-3 shadow-sm">
<div class="card-body">
<h6 class="card-title mb-1"><?= htmlspecialchars($p["usuario"]) ?></h6>
<p class="card-text"><?= $p["texto"] ?></p>
<a href="?curtir=<?= $i ?>" class="btn btn-outline-success btn-sm">👍 <?= $p["curtidas"] ?></a>
</div>
</div>
<?php endforeach; ?>
<?php endif; ?>
</div>

</body>
</html>