<?php
session_start();

// 🔒 se não estiver logado, volta pro login
if (!isset($_SESSION["usuario_logado"])) {
    header("Location: login.php");
    exit;
}

$usuario = $_SESSION["usuario_logado"];

// cria array de posts
if (!isset($_SESSION["posts"])) {
    $_SESSION["posts"] = [];
}

// 📝 CRIAR POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conteudo = $_POST["post"];

    if ($conteudo != "") {
        $novoPost = [
            "usuario" => $usuario["nome"],
            "arroba" => "@" . $usuario["username"],
            "conteudo" => $conteudo
        ];

        $_SESSION["posts"][] = $novoPost;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Meu blog</title>

<link rel="stylesheet" href="./css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
<script src="./javascript/script.js" defer></script>
</head>

<body>

<div class="navega">
    <button><i class="fa-solid fa-house"></i></button>
    <button><i class="fa-solid fa-magnifying-glass"></i></button>
    <button><i class="fa-solid fa-circle-plus"></i></button>

    <a href="logout.php">
        <button><i class="fa-solid fa-arrow-right-from-bracket"></i></button>
    </a>
</div>

<div class="container">

<!-- PERFIL -->
<div class="post-user">

    <div class="perfil">
        <div class="ftusuario">
            <img src="./img/Baki Hanma.jpeg">
        </div>

        <div>
            <div class="username"><?php echo $usuario["nome"]; ?></div>
            <div class="arroba">@<?php echo $usuario["username"]; ?></div>
        </div>

        <div class="bnt-edit">
            <button>Editar perfil</button>
        </div>
    </div>

    <!-- POST -->
    <form method="POST" class="post-box">
        <textarea name="post" rows="3" placeholder="O que você está pensando?"></textarea>
        <button class="post-btn">Postar</button>
    </form>

</div>

<!-- POSTS -->
<?php foreach (array_reverse($_SESSION["posts"]) as $p): ?>
<div class="container2">

    <div class="post-user2">
        <img src="./img/Baki Hanma.jpeg">

        <div class="user-info">
            <div class="user2"><?php echo $p["usuario"]; ?></div>
            <div class="user-arroba"><?php echo $p["arroba"]; ?></div>
        </div>
    </div>

    <div class="post-content">
        <?php echo $p["conteudo"]; ?>
    </div>

    <div class="bnt-reacao">
      <button class="btn-like">
    <span class="icone">🤍</span> Curtir 
    <span class="like-count">0</span>
</button>
    </div>

</div>
<?php endforeach; ?>

</div>

</body>
</html>