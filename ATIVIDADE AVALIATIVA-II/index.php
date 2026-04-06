<?php
session_start();

$erro = "";

// 🔒 ADMIN (senha criptografada)
$admin = [
    [
        "email" => "admin@gmail.com",
        "senha" => password_hash("123456", PASSWORD_DEFAULT),
        "nome" => "Administrador"
    ]
];

// 📦 usuários cadastrados
if (!isset($_SESSION["usuarios"])) {
    $_SESSION["usuarios"] = [];
}

// 🔗 junta admin + cadastrados
$usuarios = array_merge($admin, $_SESSION["usuarios"]);

// 🔐 LOGIN
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"] ?? "";
    $senha = $_POST["senha"] ?? "";

    $encontrado = false;

    foreach ($usuarios as $user) {

        if ($user["email"] == $email && password_verify($senha, $user["senha"])) {

            $_SESSION["usuario_logado"] = $user;

            header("Location: feed.php");
            exit;
        }
    }

    $erro = "Email ou senha incorretos!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link rel="stylesheet" href="./css/login.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
<script src="./javascript/script.js" defer></script>
</head>

<body>

<form method="POST">

    <div class="login-container">

    <h1>Login</h1>

        <?php if ($erro != ""): ?>
        <p style="color:red; margin-bottom:10px;"><?php echo $erro; ?></p>
        <?php endif; ?>

        <div class="input-box">
        <label>Email:</label>
        <input type="email" name="email" placeholder="Digite seu email" required>
        <i class="fa-solid fa-envelope"></i>
        </div>

        <div class="input-box">
        <label>Senha:</label>
        <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
        <i class="fa-solid fa-eye" id="toggleSenha" style="cursor:pointer;"></i>
        </div>

        <div class="button-box">
        <button type="submit">Login</button>
        </div>

        <div class="register-box">
        <p>Não tem conta? <a href="cadastro.php">Cadastrar-se</a></p>
        </div>

    </div>

</form>

</body>
</html>